<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use App\Models\Gym\{Member, SubscriptionPlan, Trainer, MemberSubscription, Offer, SalesTransaction, Coupon};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CreateSubscriptionSale extends Component
{
    public $member_id, $plan_id, $trainer_id, $offer_id, $sales_user_id;
    public $price = 0,
        $discount = 0,
        $total = 0,
        $paid_amount = 0,
        $remaining_amount = 0;
    public $payment_status = 'unpaid',
        $payment_method = 'cash';
    public $status = 'active',
        $auto_renew = false,
        $notes;
    public $start_date, $end_date;
    public $coupon_code,
        $coupon_discount = 0,
        $appliedCoupon = null;

    public $search_member = '',
        $memberResults = [],
        $selectedMemberName = '';
    public $selectedMember = null;
    public $lastInvoiceId = null;
    public $confirmRenew = false;
    public $showInvoicePreview = false;

    // نظام الدفعات المتعددة
    public $payments = [];
    public $enableMultiplePayments = false;

    protected $listeners = ['confirmRenewal', 'addPayment', 'removePayment'];

    public function mount()
    {
        $this->sales_user_id = Auth::id();
    }

    protected function rules()
    {
        return [
            'member_id' => 'required|exists:members,id',
            'plan_id' => 'required|exists:subscription_plans,id',
            'price' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0|max:' . ($this->total ?? 0),
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'payment_method' => 'required|in:cash,visa,transfer,coupon',
            'trainer_id' => 'nullable|exists:gym_trainers,id',
            'offer_id' => 'nullable|exists:gym_offers,id',
        ];
    }
    public function removeCoupon()
    {
        if ($this->appliedCoupon) {
            // إزالة تأثير الكوبون من الخصم الكلي
            $this->discount -= $this->coupon_discount;
            $this->coupon_discount = 0;
            $this->appliedCoupon = null;
            $this->coupon_code = null;

            $this->calculateTotals();

            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'info',
                'message' => '❌ تم إلغاء الكوبون بنجاح.',
            ]);
        } else {
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'warning',
                'message' => '⚠️ لا يوجد كوبون مطبق حالياً.',
            ]);
        }
    }

    public function updatedSearchMember()
    {
        $query = trim($this->search_member);
        if (strlen($query) >= 2) {
            $this->memberResults = Member::where(function ($q) use ($query) {
                $q->where('code', 'like', "%{$query}%")
                    ->orWhere('first_name', 'like', "%{$query}%")
                    ->orWhere('last_name', 'like', "%{$query}%")
                    ->orWhere('phone', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%");
            })
                ->limit(10)
                ->get(['id', 'code', 'first_name', 'last_name', 'phone', 'email', 'status']);
        } else {
            $this->memberResults = [];
        }
    }

    public function selectMember($id)
    {
        $member = Member::with([
            'subscriptions' => function ($q) {
                $q->latest()->limit(5);
            },
        ])->find($id);

        if ($member) {
            $this->member_id = $member->id;
            $this->selectedMemberName = "{$member->first_name} {$member->last_name} ({$member->code})";
            $this->selectedMember = $member;
            $this->memberResults = [];
            $this->search_member = '';

            $activeSubscription = $member->subscriptions()->where('status', 'active')->where('end_date', '>=', now())->first();

            if ($activeSubscription) {
                $this->dispatchBrowserEvent('show-toast', [
                    'type' => 'warning',
                    'message' => 'تنبيه: العضو لديه اشتراك نشط حتى ' . Carbon::parse($activeSubscription->end_date)->format('Y-m-d'),
                ]);
            }

            $this->emit('memberSelected');
        }
    }
    public function updatedPlanId($value)
    {
        $plan = SubscriptionPlan::find($value);

        if ($plan) {
            // ضبط السعر والمدة حسب الخطة
            $this->price = $plan->price ?? 0;
            $this->start_date = Carbon::now()->format('Y-m-d');
            $this->end_date = Carbon::now()
                ->addDays($plan->duration_days ?? 30)
                ->format('Y-m-d');
        }

        // إعادة حساب الخصومات الكلية (العرض + الكوبون)
        $this->recalculateAllDiscounts();
    }

    public function updatedOfferId($value)
    {
        // تطبيق العرض الجديد
        $offer = Offer::find($value);
        if ($offer && $offer->status === 'active') {
            $this->discount = $offer->type === 'percentage' ? ($this->price * $offer->value) / 100 : $offer->value;
        } else {
            // لو تم إلغاء العرض أو غير صالح
            $this->discount = 0;
        }

        // إعادة حساب كل القيم الإجمالية
        $this->recalculateAllDiscounts();
    }

    public function updatedPrice()
    {
        $this->calculateTotals();
    }
    public function updatedDiscount()
    {
        $this->calculateTotals();
    }
    public function updatedPaidAmount()
    {
        $this->calculateTotals();
    }

    public function calculateTotals()
    {
        $this->price = floatval($this->price ?? 0);
        $this->discount = floatval($this->discount ?? 0);
        $this->paid_amount = floatval($this->paid_amount ?? 0);

        $this->total = max($this->price - $this->discount, 0);
        $this->remaining_amount = max($this->total - $this->paid_amount, 0);
        $this->payment_status = $this->remaining_amount == 0 ? 'paid' : ($this->paid_amount > 0 ? 'partial' : 'unpaid');
    }

    public function applyCoupon()
    {
        $this->validate([
            'coupon_code' => 'required|string',
            'member_id' => 'required|exists:members,id',
        ]);

        $coupon = Coupon::where('code', trim($this->coupon_code))->first();

        if (!$coupon) {
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => 'الكوبون غير موجود',
            ]);
            return;
        }

        if (method_exists($coupon, 'isValid') && !$coupon->isValid()) {
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => 'الكوبون منتهي أو غير صالح',
            ]);
            return;
        }

        if ($this->offer_id && !$coupon->allow_with_offer) {
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => 'لا يمكن استخدام الكوبون مع العرض الحالي',
            ]);
            return;
        }

        $previousUsage = DB::table('gym_coupon_usages')->where('coupon_id', $coupon->id)->where('member_id', $this->member_id)->exists();

        if ($previousUsage) {
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => 'تم استخدام هذا الكوبون من قبل',
            ]);
            return;
        }

        $this->coupon_discount = $coupon->discount_type === 'percentage' ? ($this->price * $coupon->discount_value) / 100 : $coupon->discount_value;

        $this->discount += $this->coupon_discount;
        $this->appliedCoupon = $coupon;
        $this->calculateTotals();

        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'success',
            'message' => 'تم تطبيق الكوبون بنجاح - خصم: ' . number_format($this->coupon_discount, 2) . ' ج.م',
        ]);
    }
    public function recalculateAllDiscounts()
    {
        // إعادة حساب العرض إن وجد
        if ($this->offer_id) {
            $offer = Offer::find($this->offer_id);
            if ($offer && $offer->status === 'active') {
                $this->discount = $offer->type === 'percentage' ? ($this->price * $offer->value) / 100 : $offer->value;
            } else {
                $this->discount = 0;
            }
        } else {
            $this->discount = 0;
        }

        // إعادة حساب الكوبون إن كان مطبق
        if ($this->appliedCoupon) {
            $this->coupon_discount = $this->appliedCoupon->discount_type === 'percentage' ? ($this->price * $this->appliedCoupon->discount_value) / 100 : $this->appliedCoupon->discount_value;

            // إضافة الخصم من الكوبون فوق خصم العرض
            $this->discount += $this->coupon_discount;
        }

        // إعادة حساب الإجماليات النهائية
        $this->calculateTotals();
    }

    public function confirmRenewal()
    {
        // السماح بتجاوز التنبيه واستكمال عملية التجديد
        $this->confirmRenew = true;

        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'info',
            'message' => '✅ تم تأكيد تمديد الاشتراك، يمكنك الآن حفظ العملية.',
        ]);
    }
public function save()
{
    try {
        $this->validate();

        DB::beginTransaction();

        $subscription = MemberSubscription::create([
            'member_id' => $this->member_id,
            'plan_id' => $this->plan_id,
            'trainer_id' => $this->trainer_id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'price' => $this->price,
            'discount' => $this->discount,
            'total' => $this->total,
            'paid_amount' => $this->paid_amount,
            'remaining_amount' => $this->remaining_amount,
            'payment_status' => $this->payment_status,
            'payment_method' => $this->payment_method,
            'status' => $this->status,
            'auto_renew' => $this->auto_renew,
            'notes' => $this->notes,
            'user_id' => $this->sales_user_id,
        ]);

        $invoice = SalesTransaction::create([
            'subscription_id' => $subscription->id,
            'member_id' => $this->member_id,
            'offer_id' => $this->offer_id,
            'sales_user_id' => $this->sales_user_id,
            'total' => $this->total,
            'paid_amount' => $this->paid_amount,
            'remaining_amount' => $this->remaining_amount,
            'payment_status' => $this->payment_status,
            'payment_method' => $this->payment_method,
            'discount_value' => $this->discount,
            'coupon_code' => $this->coupon_code,
            'coupon_discount' => $this->coupon_discount,
            'invoice_number' => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
            'notes' => $this->notes,
            'type' => 'new',
        ]);

        if ($this->appliedCoupon) {
            DB::table('gym_coupon_usages')->insert([
                'coupon_id' => $this->appliedCoupon->id,
                'member_id' => $this->member_id,
                'transaction_id' => $invoice->id,
                'discount_amount' => $this->coupon_discount,
                'applied_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Coupon::where('id', $this->appliedCoupon->id)->increment('used_count');
        }

        DB::commit();

        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'success',
            'message' => '✅ تم حفظ الاشتراك والفاتورة بنجاح، جاري فتح الفاتورة...'
        ]);

        // ✅ افتح الفاتورة في نافذة جديدة
        $invoiceUrl = route('gym.invoice.print', ['id' => $invoice->id]);
        $this->dispatchBrowserEvent('open-new-window', ['url' => $invoiceUrl]);

        // ✅ نظّف الشاشة بعد الحفظ
        $this->resetForm();

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error saving subscription', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'error',
            'message' => 'حدث خطأ: ' . $e->getMessage(),
        ]);
    }
}
public function resetForm()
{
    $this->reset([
        'member_id', 'plan_id', 'trainer_id', 'offer_id',
        'price', 'discount', 'total', 'paid_amount', 'remaining_amount',
        'payment_status', 'payment_method', 'status', 'auto_renew',
        'notes', 'start_date', 'end_date', 'coupon_code', 'coupon_discount',
        'appliedCoupon', 'search_member', 'memberResults', 'selectedMemberName',
        'selectedMember', 'lastInvoiceId', 'confirmRenew', 'showInvoicePreview',
        'payments', 'enableMultiplePayments'
    ]);

    // إعادة القيم الافتراضية
    $this->payment_method = 'cash';
    $this->status = 'active';
    $this->price = 0;
    $this->discount = 0;
    $this->total = 0;
    $this->paid_amount = 0;
    $this->remaining_amount = 0;
}


    public function toggleMultiplePayments()
    {
        $this->enableMultiplePayments = !$this->enableMultiplePayments;

        // إعادة ضبط بيانات الدفعات عند التبديل
        if (!$this->enableMultiplePayments) {
            $this->payments = [];
            $this->calculateTotals();
        } else {
            // عند التفعيل أول مرة، أضف دفعة افتراضية
            $this->payments = [['amount' => $this->paid_amount ?? 0, 'method' => $this->payment_method ?? 'cash', 'reference' => '', 'notes' => '']];
        }

        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'info',
            'message' => $this->enableMultiplePayments ? '✅ تم تفعيل نظام الدفعات المتعددة' : '❌ تم إلغاء تفعيل نظام الدفعات المتعددة',
        ]);
    }
    public function addPayment()
    {
        $this->payments[] = ['amount' => 0, 'method' => 'cash', 'reference' => '', 'notes' => ''];
    }

    public function removePayment($index)
    {
        unset($this->payments[$index]);
        $this->payments = array_values($this->payments);
        $this->calculatePaymentsTotal();
    }

    public function calculatePaymentsTotal()
    {
        $this->paid_amount = collect($this->payments)->sum('amount');
        $this->calculateTotals();
    }

    public function render()
    {
        return view('livewire.gym.create-subscription-sale', [
            'plans' => SubscriptionPlan::where('status', 'active')->get(),
            'trainers' => Trainer::where('status', 'active')->get(),
            'offers' => Offer::where('status', 'active')->get(),
            'salesUsers' => \App\User::all(),
        ]);
    }
}