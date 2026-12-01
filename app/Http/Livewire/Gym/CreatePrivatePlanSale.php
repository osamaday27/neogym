<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use App\Models\Gym\{Member, Trainer, PrivatePlan, PrivatePlanSale, Coupon, Offer};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CreatePrivatePlanSale extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::TRAINERS;

    public $member_id, $plan_id, $trainer_id, $sales_user_id;
    public $price = 0, $discount = 0, $total = 0, $paid_amount = 0, $remaining_amount = 0;
    public $payment_status = 'unpaid', $payment_method = 'cash';
    public $status = 'active', $auto_renew = false, $notes;
    public $start_date, $end_date;

    // 🎁 العروض والكوبونات
    public $offer_id = null;
    public $coupon_code, $coupon_discount = 0, $appliedCoupon = null;
    public $appliedOffer = null;

    // 🔍 البحث والعضو
    public $search_member = '', $memberResults = [], $selectedMemberName = '';
    public $selectedMember = null;
    public $confirmRenew = false;
    public $showInvoicePreview = false;
    public $lastInvoiceId = null;

    // 💳 نظام الدفعات المتعددة
    public $payments = [];
    public $enableMultiplePayments = false;

    protected $listeners = ['addPayment', 'removePayment', 'confirmRenewal'];

    public function mount()
    {
        $this->sales_user_id = Auth::id();
    }

    protected function rules()
    {
        return [
            'member_id' => 'required|exists:members,id',
            'plan_id' => 'required|exists:gym_private_plans,id',
            'price' => 'required|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0|max:' . ($this->total ?? 0),
            'payment_method' => 'required|in:cash,visa,transfer,coupon',
            'trainer_id' => 'nullable|exists:gym_trainers,id',
        ];
    }

    // 🔍 البحث عن العضو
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
        $member = Member::with(['subscriptions' => fn($q) => $q->latest()->limit(5)])->find($id);

        if ($member) {
            $this->member_id = $member->id;
            $this->selectedMemberName = "{$member->first_name} {$member->last_name} ({$member->code})";
            $this->selectedMember = $member;
            $this->memberResults = [];
            $this->search_member = '';

            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'info',
                'message' => __('تم اختيار العضو بنجاح')
            ]);
        }
    }

    public function clearMember()
    {
        $this->reset(['member_id', 'selectedMember', 'selectedMemberName']);
    }

    public function updatedPlanId($value)
    {
        $plan = PrivatePlan::find($value);
        if ($plan) {
            $this->price = $plan->total_price ?? 0;
            $this->start_date = now()->format('Y-m-d');
            $this->end_date = now()->addDays($plan->duration_days ?? 30)->format('Y-m-d');
            $this->calculateTotals();
        }
    }

    public function updatedPrice() { $this->calculateTotals(); }
    public function updatedDiscount() { $this->calculateTotals(); }
    public function updatedPaidAmount() { $this->calculateTotals(); }

    // ✅ تطبيق العرض عند التغيير
    public function updatedOfferId($value)
    {
        $this->applyOffer();
    }

    // 🎁 تطبيق العرض
    public function applyOffer()
    {
        if (!$this->offer_id) {
            $this->appliedOffer = null;
            $this->calculateTotals();
            return;
        }

        $offer = Offer::where('status', 'active')->find($this->offer_id);
        if (!$offer) {
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => __('العرض المحدد غير صالح')
            ]);
            return;
        }

        $this->appliedOffer = $offer;

        if ($offer->type === 'percentage') {
            $offerDiscount = ($this->price * $offer->value) / 100;
        } else {
            $offerDiscount = $offer->value;
        }

        $this->discount = $offerDiscount;
        $this->calculateTotals();

        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'success',
            'message' => __('✅ تم تطبيق العرض بنجاح')
        ]);
    }

    // 🧮 حساب الإجمالي
    public function calculateTotals()
    {
        $this->price = floatval($this->price ?? 0);
        $this->discount = floatval($this->discount ?? 0);
        $this->paid_amount = floatval($this->paid_amount ?? 0);
        $this->coupon_discount = floatval($this->coupon_discount ?? 0);

        $subtotal = max($this->price - $this->discount, 0);
        $this->total = max($subtotal - $this->coupon_discount, 0);
        $this->remaining_amount = max($this->total - $this->paid_amount, 0);
        $this->payment_status = $this->remaining_amount == 0 ? 'paid' : ($this->paid_amount > 0 ? 'partial' : 'unpaid');
    }

    // 🎫 تطبيق الكوبون
    public function applyCoupon()
    {
        $this->validate([
            'coupon_code' => 'required|string',
            'member_id' => 'required|exists:members,id'
        ]);

        $coupon = Coupon::where('code', trim($this->coupon_code))->first();

        if (!$coupon) {
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => __('الكوبون غير موجود')
            ]);
            return;
        }

        $this->appliedCoupon = $coupon;

        if ($coupon->discount_type === 'percentage') {
            $this->coupon_discount = ($this->price * $coupon->discount_value) / 100;
        } else {
            $this->coupon_discount = $coupon->discount_value;
        }

        $this->calculateTotals();

        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'success',
            'message' => __('✅ تم تطبيق الكوبون بنجاح')
        ]);
    }

    public function removeCoupon()
    {
        $this->coupon_code = null;
        $this->coupon_discount = 0;
        $this->appliedCoupon = null;
        $this->calculateTotals();
    }

    public function toggleMultiplePayments()
    {
        $this->enableMultiplePayments = !$this->enableMultiplePayments;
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

    /** ✅ دالة لتفريغ جميع الحقول بعد الحفظ */
    public function resetForm()
    {
        $this->reset([
            'member_id', 'plan_id', 'trainer_id', 'offer_id',
            'price', 'discount', 'total', 'paid_amount', 'remaining_amount',
            'payment_status', 'payment_method', 'status', 'auto_renew', 'notes',
            'start_date', 'end_date', 'coupon_code', 'coupon_discount',
            'appliedCoupon', 'appliedOffer', 'search_member', 'selectedMemberName',
            'selectedMember', 'memberResults', 'payments', 'enableMultiplePayments'
        ]);

        $this->price = 0;
        $this->discount = 0;
        $this->total = 0;
        $this->paid_amount = 0;
        $this->remaining_amount = 0;
        $this->payment_status = 'unpaid';
        $this->payment_method = 'cash';
        $this->status = 'active';
        $this->enableMultiplePayments = false;
    }
// ✅ تحميل البيانات لتعديل الاشتراك
public function edit($id)
{
    $sale = PrivatePlanSale::find($id);
    if (!$sale) {
        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'error',
            'message' => __('❌ لم يتم العثور على الاشتراك')
        ]);
        return;
    }

    $this->member_id = $sale->member_id;
    $this->plan_id = $sale->plan_id;
    $this->trainer_id = $sale->trainer_id;
    $this->offer_id = $sale->offer_id;
    $this->price = $sale->price;
    $this->discount = $sale->discount;
    $this->total = $sale->total;
    $this->paid_amount = $sale->paid_amount;
    $this->remaining_amount = $sale->remaining_amount;
    $this->payment_status = $sale->payment_status;
    $this->payment_method = $sale->payment_method;
    $this->status = $sale->status;
    $this->auto_renew = $sale->auto_renew;
    $this->notes = $sale->notes;
    $this->start_date = $sale->start_date;
    $this->end_date = $sale->end_date;
    $this->coupon_code = $sale->coupon_code;
    $this->coupon_discount = $sale->coupon_discount;
    $this->lastInvoiceId = $sale->id;

    $this->dispatchBrowserEvent('show-toast', [
        'type' => 'info',
        'message' => __('📝 تم تحميل بيانات الاشتراك للتعديل')
    ]);
}

// ✅ تحديث بيانات الاشتراك بعد التعديل
public function update()
{
    $this->validate();

    try {
        DB::beginTransaction();

        $sale = PrivatePlanSale::find($this->lastInvoiceId);
        if (!$sale) {
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => __('❌ الاشتراك غير موجود')
            ]);
            return;
        }

        $sale->update([
            'member_id' => $this->member_id,
            'plan_id' => $this->plan_id,
            'trainer_id' => $this->trainer_id,
            'offer_id' => $this->offer_id,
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
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'coupon_code' => $this->coupon_code,
            'coupon_discount' => $this->coupon_discount,
        ]);

        DB::commit();

        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'success',
            'message' => __('✅ تم حفظ التعديلات بنجاح')
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Private Plan Sale Update Error', ['error' => $e->getMessage()]);
        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'error',
            'message' => __('حدث خطأ أثناء التحديث: ') . $e->getMessage()
        ]);
    }
}

    public function save()
    {
        try {
            $this->validate();
            DB::beginTransaction();

            $sale = PrivatePlanSale::create([
                'member_id' => $this->member_id,
                'plan_id' => $this->plan_id,
                'trainer_id' => $this->trainer_id,
                'sales_user_id' => $this->sales_user_id,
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
                'start_date' => $this->start_date,
                'end_date' => $this->end_date,
                'coupon_code' => $this->coupon_code,
                'coupon_discount' => $this->coupon_discount,
                'offer_id' => $this->offer_id,
                'invoice_number' => 'PPS-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
            ]);

            DB::commit();

            $this->lastInvoiceId = $sale->id;

            // ✅ تفريغ الحقول بعد الحفظ مباشرة
            $this->resetForm();

            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'success',
                'message' => __('✅ تم حفظ بيع الخطة الخاصة وتم تفريغ الحقول')
            ]);

            $this->dispatchBrowserEvent('open-new-window', [
                'url' => route('gym.private_plan_sales.print', ['id' => $sale->id])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Private Plan Sale Error', ['error' => $e->getMessage()]);
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => __('حدث خطأ أثناء الحفظ: ') . $e->getMessage()
            ]);
        }
    }

    public function render()
    {
        return view('livewire.gym.create-private-plan-sale', [
            'plans' => PrivatePlan::where('status', 'active')->get(),
            'trainers' => Trainer::where('status', 'active')->get(),
            'salesUsers' => \App\User::all(),
            'offers' => Offer::where('status', 'active')->get(),
        ]);
    }
}