<?php

namespace App\Services\Gym;

use App\Models\Gym\Coupon;
use App\Models\Gym\GymPayment;
use App\Models\Gym\Member;
use App\Models\Gym\MemberSubscription;
use App\Models\Gym\Offer;
use App\Models\Gym\Payment;
use App\Models\Gym\SalesTransaction;
use App\Models\Gym\SubscriptionPlan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Subscription lifecycle: sell / renew, freeze, unfreeze, expire.
 * Every multi-table or money-moving write runs inside a single DB transaction.
 */
class SubscriptionService
{
    public const FROZEN = 'paused';

    /** Sale payment methods -> treasury ledger (payments.method enum: cash|card|bank). */
    private const LEDGER_METHODS = ['cash' => 'cash', 'visa' => 'card', 'transfer' => 'bank'];

    /**
     * @param  array{member_id:int, plan_id:int, trainer_id?:?int, offer_id?:?int, coupon_code?:?string,
     *               start_date?:?string, payments?:array<int,array{amount:float,method:string,reference?:?string,notes?:?string}>,
     *               paid_amount?:float, payment_method?:string, auto_renew?:bool, notes?:?string}  $data
     */
    public function sell(array $data, int $salesUserId): SalesTransaction
    {
        return DB::transaction(function () use ($data, $salesUserId) {
            $member = Member::findOrFail($data['member_id']);
            $plan = SubscriptionPlan::where('status', 'active')->findOrFail($data['plan_id']);
            $offer = ! empty($data['offer_id'])
                ? Offer::where('status', 'active')
                    ->where(fn ($q) => $q->whereNull('start_date')->orWhereDate('start_date', '<=', today()))
                    ->where(fn ($q) => $q->whereNull('end_date')->orWhereDate('end_date', '>=', today()))
                    ->find($data['offer_id'])
                : null;
            $coupon = $this->resolveCoupon($data['coupon_code'] ?? null, $member->id, $offer !== null);

            $payments = $this->normalizePayments($data);
            $pricing = SubscriptionPricing::calculate(
                (float) $plan->price,
                $offer,
                $coupon,
                array_sum(array_column($payments, 'amount'))
            );

            $start = Carbon::parse($data['start_date'] ?? today())->startOfDay();
            $method = $payments[0]['method'] ?? ($data['payment_method'] ?? 'cash');

            $subscription = MemberSubscription::create([
                'member_id' => $member->id,
                'plan_id' => $plan->id,
                'trainer_id' => $data['trainer_id'] ?? null,
                'start_date' => $start,
                'end_date' => $start->copy()->addDays(max((int) $plan->duration_days, 1)),
                'price' => $pricing->price,
                'discount' => $pricing->totalDiscount(),
                'total' => $pricing->total,
                'paid_amount' => $pricing->paid,
                'remaining_amount' => $pricing->remaining,
                'payment_status' => $pricing->paymentStatus,
                'payment_method' => $method,
                'status' => 'active',
                'auto_renew' => (bool) ($data['auto_renew'] ?? false),
                'notes' => $data['notes'] ?? null,
                'user_id' => $salesUserId,
            ]);

            $invoice = SalesTransaction::create([
                'subscription_id' => $subscription->id,
                'member_id' => $member->id,
                'offer_id' => $offer?->id,
                'sales_user_id' => $salesUserId,
                'total' => $pricing->total,
                'paid_amount' => $pricing->paid,
                'remaining_amount' => $pricing->remaining,
                'payment_status' => $pricing->paymentStatus,
                'payment_method' => $method,
                'discount_value' => $pricing->totalDiscount(),
                'coupon_code' => $coupon?->code,
                'coupon_discount' => $pricing->couponDiscount,
                'invoice_number' => $this->invoiceNumber(),
                'notes' => $data['notes'] ?? null,
                'type' => 'new',
            ]);

            $this->recordPayments($invoice, $member->id, $payments, $pricing->paid, $salesUserId);

            if ($coupon) {
                DB::table('gym_coupon_usages')->insert([
                    'coupon_id' => $coupon->id,
                    'member_id' => $member->id,
                    'transaction_id' => $invoice->id,
                    'discount_amount' => $pricing->couponDiscount,
                    'applied_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $coupon->increment('used_count');
            }

            $member->update(['last_subscription_date' => $start, 'status' => 'active']);

            return $invoice;
        });
    }

    /** Collect an outstanding balance against an existing invoice. */
    public function collect(SalesTransaction $invoice, float $amount, string $method, int $userId): SalesTransaction
    {
        return DB::transaction(function () use ($invoice, $amount, $method, $userId) {
            $invoice = SalesTransaction::lockForUpdate()->findOrFail($invoice->id);
            $amount = round(min(max($amount, 0), (float) $invoice->remaining_amount), 2);

            if ($amount <= 0) {
                throw ValidationException::withMessages(['amount' => __('لا يوجد مبلغ مستحق على هذه الفاتورة.')]);
            }

            $paid = round((float) $invoice->paid_amount + $amount, 2);
            $state = [
                'paid_amount' => $paid,
                'remaining_amount' => round((float) $invoice->total - $paid, 2),
                'payment_status' => SubscriptionPricing::status((float) $invoice->total, $paid),
            ];
            $invoice->update($state);
            $invoice->subscription?->update($state);

            $this->recordPayments($invoice, $invoice->member_id, [['amount' => $amount, 'method' => $method]], $amount, $userId);

            return $invoice;
        });
    }

    public function freeze(MemberSubscription $subscription, ?string $reason = null): MemberSubscription
    {
        return DB::transaction(function () use ($subscription, $reason) {
            $sub = MemberSubscription::lockForUpdate()->findOrFail($subscription->id);

            if ($sub->status !== 'active' || $sub->end_date->lt(today())) {
                throw ValidationException::withMessages(['subscription' => __('يمكن تجميد الاشتراكات السارية فقط.')]);
            }

            $sub->update([
                'status' => self::FROZEN,
                'frozen_at' => today(),
                'notes' => trim(($sub->notes ?? '')."\nFrozen ".today()->toDateString().($reason ? ": {$reason}" : '')),
            ]);

            return $sub;
        });
    }

    /** Unfreezing pushes end_date forward by the number of frozen days. */
    public function unfreeze(MemberSubscription $subscription): MemberSubscription
    {
        return DB::transaction(function () use ($subscription) {
            $sub = MemberSubscription::lockForUpdate()->findOrFail($subscription->id);

            if ($sub->status !== self::FROZEN) {
                throw ValidationException::withMessages(['subscription' => __('الاشتراك غير مجمد.')]);
            }

            $frozenDays = $sub->frozen_at ? Carbon::parse($sub->frozen_at)->diffInDays(today()) : 0;

            $sub->update([
                'status' => 'active',
                'frozen_at' => null,
                'end_date' => $sub->end_date->copy()->addDays($frozenDays),
            ]);

            return $sub;
        });
    }

    /** Marks every past-due active subscription expired. Returns affected rows. */
    public function expireDue(?Carbon $today = null): int
    {
        $today ??= today();

        return MemberSubscription::where('status', 'active')
            ->whereDate('end_date', '<', $today)
            ->update(['status' => 'expired', 'updated_at' => now()]);
    }

    private function resolveCoupon(?string $code, int $memberId, bool $hasOffer): ?Coupon
    {
        $code = trim((string) $code);
        if ($code === '') {
            return null;
        }

        $coupon = Coupon::where('code', $code)->lockForUpdate()->first();

        $error = match (true) {
            ! $coupon => __('الكوبون غير موجود'),
            ! $coupon->isValid() => __('الكوبون منتهي أو غير صالح'),
            $hasOffer && ! $coupon->allow_with_offer => __('لا يمكن استخدام الكوبون مع العرض الحالي'),
            DB::table('gym_coupon_usages')->where('coupon_id', $coupon->id)->where('member_id', $memberId)->count()
                >= max((int) ($coupon->usage_per_user ?? 1), 1) => __('تم استخدام هذا الكوبون من قبل'),
            default => null,
        };

        if ($error) {
            throw ValidationException::withMessages(['coupon_code' => $error]);
        }

        return $coupon;
    }

    private function normalizePayments(array $data): array
    {
        $lines = $data['payments'] ?? [];
        if (! $lines && ($data['paid_amount'] ?? 0) > 0) {
            $lines = [['amount' => $data['paid_amount'], 'method' => $data['payment_method'] ?? 'cash']];
        }

        return array_values(array_filter(array_map(fn ($p) => [
            'amount' => round(max((float) ($p['amount'] ?? 0), 0), 2),
            'method' => in_array($p['method'] ?? 'cash', ['cash', 'visa', 'transfer', 'coupon'], true) ? $p['method'] : 'cash',
            'reference' => $p['reference'] ?? null,
            'notes' => $p['notes'] ?? null,
        ], $lines), fn ($p) => $p['amount'] > 0));
    }

    /** Writes payment lines + the treasury ledger entry, capped at the amount actually applied. */
    private function recordPayments(SalesTransaction $invoice, int $memberId, array $lines, float $applied, int $userId): void
    {
        foreach ($lines as $line) {
            if ($applied <= 0) {
                break;
            }
            $amount = min($line['amount'], $applied);
            $applied = round($applied - $amount, 2);

            GymPayment::create([
                'transaction_id' => $invoice->id,
                'amount' => $amount,
                'method' => $line['method'],
                'reference' => $line['reference'] ?? null,
                'notes' => $line['notes'] ?? null,
            ]);

            if ($line['method'] === 'coupon') {
                continue; // vouchers are not cash-in; keep them out of the treasury ledger
            }

            Payment::create([
                'member_id' => $memberId,
                'amount' => $amount,
                'method' => self::LEDGER_METHODS[$line['method']] ?? 'cash',
                'date' => today()->toDateString(),
                'notes' => 'Invoice '.$invoice->invoice_number,
                'user_id' => $userId,
            ]);
        }
    }

    private function invoiceNumber(): string
    {
        do {
            $number = 'INV-'.date('Ymd').'-'.strtoupper(Str::random(6));
        } while (SalesTransaction::where('invoice_number', $number)->exists());

        return $number;
    }
}
