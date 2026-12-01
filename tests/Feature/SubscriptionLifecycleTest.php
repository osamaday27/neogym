<?php

namespace Tests\Feature;

use App\Http\Livewire\Gym\CreateSubscriptionSale;
use App\Jobs\ExpireSubscriptionsJob;
use App\Models\Gym\Coupon;
use App\Models\Gym\GymPayment;
use App\Models\Gym\MemberSubscription;
use App\Models\Gym\Offer;
use App\Models\Gym\Payment;
use App\Models\Gym\SalesTransaction;
use App\Services\Gym\SubscriptionService;
use App\Support\GymPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class SubscriptionLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private function service(): SubscriptionService
    {
        return app(SubscriptionService::class);
    }

    public function test_sale_creates_subscription_invoice_and_ledger_atomically(): void
    {
        $user = $this->staff([GymPermissions::SUBSCRIPTIONS]);
        $member = $this->member();
        $plan = $this->plan(['price' => 600, 'duration_days' => 30]);

        $invoice = $this->service()->sell([
            'member_id' => $member->id,
            'plan_id' => $plan->id,
            'payments' => [['amount' => 200, 'method' => 'cash'], ['amount' => 100, 'method' => 'visa']],
        ], $user->id);

        $sub = $invoice->subscription;
        $this->assertSame('active', $sub->status);
        $this->assertTrue($sub->end_date->equalTo(today()->addDays(30)));
        $this->assertEquals(600, $invoice->total);
        $this->assertEquals(300, $invoice->paid_amount);
        $this->assertEquals(300, $invoice->remaining_amount);
        $this->assertSame('partial', $invoice->payment_status);
        $this->assertSame(2, GymPayment::where('transaction_id', $invoice->id)->count());
        $this->assertEquals(300, Payment::sum('amount'));
    }

    public function test_livewire_sale_ignores_tampered_client_totals(): void
    {
        $this->actingAs($this->staff([GymPermissions::SUBSCRIPTIONS]));
        $member = $this->member();
        $plan = $this->plan(['price' => 900]);

        Livewire::test(CreateSubscriptionSale::class)
            ->set('member_id', $member->id)
            ->set('plan_id', $plan->id)
            ->set('price', 1)          // tampered
            ->set('total', 1)          // tampered
            ->set('discount', 899)     // tampered
            ->set('paid_amount', 0)
            ->call('save')
            ->assertHasNoErrors();

        $invoice = SalesTransaction::firstOrFail();
        $this->assertEquals(900, $invoice->total);
        $this->assertEquals(0, $invoice->discount_value);
        $this->assertSame('unpaid', $invoice->payment_status);
        $this->assertSame(auth()->id(), (int) $invoice->sales_user_id);
    }

    public function test_offer_and_coupon_applied_and_coupon_single_use(): void
    {
        $user = $this->staff();
        $member = $this->member();
        $plan = $this->plan(['price' => 1000]);
        $offer = Offer::create(['name' => 'Summer', 'type' => 'percentage', 'value' => 10, 'status' => 'active', 'start_date' => today()->subDay(), 'end_date' => today()->addMonth()]);
        Coupon::create(['code' => 'IRON50', 'discount_type' => 'fixed', 'discount_value' => 50, 'status' => 'active', 'allow_with_offer' => true]);

        $invoice = $this->service()->sell(['member_id' => $member->id, 'plan_id' => $plan->id, 'offer_id' => $offer->id, 'coupon_code' => 'IRON50', 'paid_amount' => 850], $user->id);

        $this->assertEquals(850, $invoice->total);
        $this->assertSame('paid', $invoice->payment_status);
        $this->assertSame(1, Coupon::first()->used_count);

        $this->expectException(ValidationException::class);
        $this->service()->sell(['member_id' => $member->id, 'plan_id' => $plan->id, 'coupon_code' => 'IRON50'], $user->id);
    }

    public function test_failed_sale_rolls_back_everything(): void
    {
        $user = $this->staff();
        $member = $this->member();
        $plan = $this->plan();
        Coupon::create(['code' => 'DEAD', 'discount_type' => 'fixed', 'discount_value' => 10, 'status' => 'inactive']);

        try {
            $this->service()->sell(['member_id' => $member->id, 'plan_id' => $plan->id, 'coupon_code' => 'DEAD'], $user->id);
        } catch (ValidationException) {
        }

        $this->assertSame(0, MemberSubscription::count());
        $this->assertSame(0, SalesTransaction::count());
    }

    public function test_collect_balance_settles_invoice(): void
    {
        $user = $this->staff();
        $invoice = $this->service()->sell(['member_id' => $this->member()->id, 'plan_id' => $this->plan(['price' => 400])->id, 'paid_amount' => 100], $user->id);

        $invoice = $this->service()->collect($invoice, 1000, 'cash', $user->id); // over-collection is capped

        $this->assertEquals(400, $invoice->paid_amount);
        $this->assertEquals(0, $invoice->remaining_amount);
        $this->assertSame('paid', $invoice->payment_status);
        $this->assertSame('paid', $invoice->subscription->fresh()->payment_status);
        $this->assertEquals(400, Payment::sum('amount'));
    }

    public function test_freeze_and_unfreeze_extends_end_date(): void
    {
        $sub = $this->activeSubscription($this->member(), ['end_date' => today()->addDays(10)]);

        $this->travelTo(today());
        $this->service()->freeze($sub, 'travel');
        $this->assertSame(SubscriptionService::FROZEN, $sub->fresh()->status);

        $this->travel(7)->days();
        $sub = $this->service()->unfreeze($sub);

        $this->assertSame('active', $sub->status);
        $this->assertTrue($sub->end_date->equalTo(today()->subDays(7)->addDays(17)));
    }

    public function test_cannot_freeze_expired_subscription(): void
    {
        $sub = $this->activeSubscription($this->member(), ['status' => 'expired', 'end_date' => today()->subDay()]);
        $this->expectException(ValidationException::class);
        $this->service()->freeze($sub);
    }

    public function test_expire_job_expires_only_past_due_active_subscriptions(): void
    {
        $member = $this->member();
        $due = $this->activeSubscription($member, ['end_date' => today()->subDay()]);
        $current = $this->activeSubscription($member, ['end_date' => today()]);
        $frozen = $this->activeSubscription($member, ['end_date' => today()->subDays(3), 'status' => SubscriptionService::FROZEN]);

        ExpireSubscriptionsJob::dispatchSync();

        $this->assertSame('expired', $due->fresh()->status);
        $this->assertSame('active', $current->fresh()->status);
        $this->assertSame(SubscriptionService::FROZEN, $frozen->fresh()->status);
    }
}
