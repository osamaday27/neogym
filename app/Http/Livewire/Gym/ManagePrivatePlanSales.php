<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Gym\{PrivatePlanSale, Member, Trainer, PrivatePlan, Payment};
use Illuminate\Support\Facades\{DB, Log, Auth};
use Carbon\Carbon;

class ManagePrivatePlanSales extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::TRAINERS;

    use WithPagination;

    // 🔍 البحث والتصفية
    public $search = '';
    public $filterStatus = 'all';
    public $filterPaymentStatus = 'all';
    public $filterTrainer = 'all';
    public $dateFrom = '';
    public $dateTo = '';
    public $perPage = 15;

    // 📊 الإحصائيات
    public $totalSales = 0;
    public $totalRevenue = 0;
    public $totalPaid = 0;
    public $totalRemaining = 0;
    public $activeSales = 0;

    // 💰 الدفعات
    public $selectedSale = null;
    public $payment_amount;
    public $payment_method = 'cash';
    public $payment_note = '';
    public $payments = [];

    // 📝 التعديل
    public $editMode = false;
    public $sale_id;
    public $discount = 0;
    public $notes = '';

    // 🎯 التجميد والإلغاء
    public $freeze_days = 0;
    public $freeze_reason = '';
    public $cancellation_reason = '';

    protected $listeners = [
        'refreshSales' => 'loadSales',
        'paymentAdded' => 'loadSales'
    ];

    protected $queryString = [
        'search' => ['except' => ''],
        'filterStatus' => ['except' => 'all'],
        'filterPaymentStatus' => ['except' => 'all']
    ];

    public function mount()
    {
        $this->dateFrom = now()->subMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
        $this->calculateStatistics();
    }

    /** 📊 حساب الإحصائيات */
    public function calculateStatistics()
    {
        $query = PrivatePlanSale::query();

        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }
        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        $this->totalSales = $query->count();
        $this->totalRevenue = $query->sum('total');
        $this->totalPaid = $query->sum('paid_amount');
        $this->totalRemaining = $query->sum('remaining_amount');
        $this->activeSales = $query->where('status', 'active')->count();
    }

    /** 🔄 تحميل بيانات المبيعات */
    public function loadSales()
    {
        $this->calculateStatistics();
        $this->resetPage();
    }

    /** 🔍 البحث والتصفية */
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingFilterPaymentStatus()
    {
        $this->resetPage();
    }

    /** 🔄 إعادة تعيين الفلاتر */
    public function resetFilters()
    {
        $this->search = '';
        $this->filterStatus = 'all';
        $this->filterPaymentStatus = 'all';
        $this->filterTrainer = 'all';
        $this->dateFrom = now()->subMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
        $this->resetPage();
    }

    /** 👁️ عرض تفاصيل الاشتراك */
    public function viewSale($id)
    {
        try {
            $this->selectedSale = PrivatePlanSale::with(['member', 'plan', 'trainer', 'payments'])
                ->find($id);

            if (!$this->selectedSale) {
                session()->flash('error', __('⚠️ لم يتم العثور على الاشتراك المطلوب'));
                return;
            }

            $this->payments = $this->selectedSale->payments()
                ->latest()
                ->get();

            $this->dispatchBrowserEvent('show-details-modal');

        } catch (\Exception $e) {
            Log::error('View Sale Error', ['error' => $e->getMessage()]);
            session()->flash('error', __('❌ حدث خطأ أثناء جلب البيانات'));
        }
    }

    /** ✏️ تعديل الاشتراك */
    public function editSale($id)
    {
        try {
            $sale = PrivatePlanSale::find($id);

            if (!$sale) {
                session()->flash('error', __('⚠️ لم يتم العثور على الاشتراك'));
                return;
            }

            $this->editMode = true;
            $this->sale_id = $sale->id;
            $this->discount = $sale->discount ?? 0;
            $this->notes = $sale->notes ?? '';
            $this->selectedSale = $sale;

            $this->dispatchBrowserEvent('show-edit-modal');

        } catch (\Exception $e) {
            Log::error('Edit Sale Error', ['error' => $e->getMessage()]);
            session()->flash('error', __('❌ حدث خطأ أثناء جلب بيانات التعديل'));
        }
    }

    /** 💾 حفظ التعديلات */
    public function updateSale()
    {
        $this->validate([
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500'
        ]);

        $sale = PrivatePlanSale::find($this->sale_id);
        
        if (!$sale) return;

        try {
            DB::beginTransaction();

            $sale->discount = $this->discount;
            $sale->notes = $this->notes;
            
            // إعادة حساب الإجمالي
            $originalTotal = $sale->plan->price;
            $sale->total = $originalTotal - $this->discount;
            $sale->remaining_amount = $sale->total - $sale->paid_amount;
            
            $sale->save();

            DB::commit();

            $this->dispatchBrowserEvent('hide-edit-modal');
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'success',
                'message' => __('✅ تم تحديث البيانات بنجاح')
            ]);

            $this->resetEditForm();
            $this->loadSales();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update Sale Error', ['error' => $e->getMessage()]);
            
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => __('❌ حدث خطأ أثناء التحديث')
            ]);
        }
    }

    /** ⏸️ تجميد الاشتراك */
    public function openFreezeModal($id)
    {
        $this->selectedSale = PrivatePlanSale::find($id);
        $this->freeze_days = 0;
        $this->freeze_reason = '';
        $this->dispatchBrowserEvent('show-freeze-modal');
    }

    public function freezeSale()
    {
        $this->validate([
            'freeze_days' => 'required|integer|min:1|max:90',
            'freeze_reason' => 'required|string|max:255'
        ]);

        if (!$this->selectedSale) return;

        try {
            DB::beginTransaction();

            $this->selectedSale->status = 'frozen';
            $this->selectedSale->frozen_at = now();
            $this->selectedSale->freeze_days = $this->freeze_days;
            $this->selectedSale->freeze_reason = $this->freeze_reason;
            $this->selectedSale->freeze_end_date = now()->addDays($this->freeze_days);
            $this->selectedSale->save();

            DB::commit();

            $this->dispatchBrowserEvent('hide-freeze-modal');
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'success',
                'message' => __('❄️ تم تجميد الاشتراك لمدة ') . $this->freeze_days . __(' يوم')
            ]);

            $this->loadSales();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Freeze Sale Error', ['error' => $e->getMessage()]);
        }
    }

    /** 🔓 إلغاء التجميد */
    public function unfreezeSale($id)
    {
        $sale = PrivatePlanSale::find($id);
        
        if (!$sale || $sale->status !== 'frozen') {
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => __('⚠️ الاشتراك ليس مجمداً')
            ]);
            return;
        }

        $sale->status = 'active';
        $sale->frozen_at = null;
        $sale->freeze_days = null;
        $sale->freeze_reason = null;
        $sale->freeze_end_date = null;
        $sale->save();

        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'success',
            'message' => __('✅ تم إلغاء التجميد بنجاح')
        ]);

        $this->loadSales();
    }

    /** ❌ إلغاء الاشتراك */
    public function openCancelModal($id)
    {
        $this->selectedSale = PrivatePlanSale::find($id);
        $this->cancellation_reason = '';
        $this->dispatchBrowserEvent('show-cancel-modal');
    }

    public function cancelSale()
    {
        $this->validate([
            'cancellation_reason' => 'required|string|max:255'
        ]);

        if (!$this->selectedSale) return;

        try {
            DB::beginTransaction();

            $this->selectedSale->status = 'cancelled';
            $this->selectedSale->cancelled_at = now();
            $this->selectedSale->cancellation_reason = $this->cancellation_reason;
            $this->selectedSale->cancelled_by = Auth::id();
            $this->selectedSale->save();

            DB::commit();

            $this->dispatchBrowserEvent('hide-cancel-modal');
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'success',
                'message' => __('❌ تم إلغاء الاشتراك')
            ]);

            $this->loadSales();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Cancel Sale Error', ['error' => $e->getMessage()]);
        }
    }

    /** ⏸️ إيقاف أو تشغيل الاشتراك */
    public function toggleStatus($id)
    {
        $sale = PrivatePlanSale::find($id);
        
        if (!$sale) return;

        if ($sale->status === 'frozen' || $sale->status === 'cancelled') {
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'warning',
                'message' => __('⚠️ لا يمكن تغيير حالة اشتراك مجمد أو ملغي')
            ]);
            return;
        }

        $sale->status = $sale->status === 'active' ? 'stopped' : 'active';
        $sale->save();

        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'info',
            'message' => __('🔁 تم تغيير الحالة إلى: ') . ($sale->status === 'active' ? __('نشط') : __('متوقف'))
        ]);

        $this->loadSales();
    }

    /** 💰 فتح مودال الدفع */
    public function openAddPaymentModal($id)
    {
        $this->selectedSale = PrivatePlanSale::with(['member'])->find($id);
        
        if (!$this->selectedSale) return;

        $this->payment_amount = '';
        $this->payment_method = 'cash';
        $this->payment_note = '';
        $this->dispatchBrowserEvent('show-payment-modal');
    }

    /** 💳 إضافة دفعة جديدة */
    public function addPayment()
    {
        $this->validate([
            'payment_amount' => [
                'required',
                'numeric',
                'min:1',
                'max:' . $this->selectedSale->remaining_amount
            ],
            'payment_method' => 'required|in:cash,visa,transfer',
            'payment_note' => 'nullable|string|max:255'
        ], [
            'payment_amount.required' => __('يرجى إدخال قيمة الدفعة'),
            'payment_amount.numeric' => __('قيمة الدفعة يجب أن تكون رقمية'),
            'payment_amount.max' => __('المبلغ المدخل أكبر من المبلغ المتبقي')
        ]);

        if (!$this->selectedSale) {
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => __('⚠️ لم يتم تحديد الاشتراك')
            ]);
            return;
        }

        try {
            DB::beginTransaction();

            // تسجيل الدفعة
            Payment::create([
                'member_id' => $this->selectedSale->member_id,
                'amount' => $this->payment_amount,
                'method' => $this->payment_method,
                'date' => now()->toDateString(),
                'notes' => trim('PT sale #'.$this->selectedSale->id.' '.($this->payment_note ?? '')),
                'user_id' => Auth::id(),
            ]);

            // تحديث الاشتراك
            $this->selectedSale->paid_amount += $this->payment_amount;
            $this->selectedSale->remaining_amount = max(0, $this->selectedSale->total - $this->selectedSale->paid_amount);
            $this->selectedSale->payment_status = $this->selectedSale->remaining_amount == 0 ? 'paid' : 'partial';
            $this->selectedSale->last_payment_date = now();
            $this->selectedSale->save();

            DB::commit();

            $this->dispatchBrowserEvent('hide-payment-modal');
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'success',
                'message' => __('💰 تم تسجيل الدفعة بنجاح')
            ]);

            $this->resetPaymentForm();
            $this->loadSales();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment Error', ['error' => $e->getMessage()]);
            
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => __('❌ حدث خطأ أثناء حفظ الدفعة')
            ]);
        }
    }

    /** 🧾 طباعة الفاتورة */
    public function printInvoice($id)
    {
        try {
            $this->dispatchBrowserEvent('open-new-window', [
                'url' => route('gym.private_plan_sales.print', ['id' => $id])
            ]);
        } catch (\Exception $e) {
            $this->dispatchBrowserEvent('show-toast', [
                'type' => 'error',
                'message' => __('⚠️ لا يمكن فتح صفحة الطباعة')
            ]);
        }
    }

    /** 📤 تصدير البيانات */
    public function exportData($format = 'excel')
    {
        $this->dispatchBrowserEvent('show-toast', [
            'type' => 'info',
            'message' => __('📥 جاري تصدير البيانات...')
        ]);

        // يمكن إضافة كود التصدير هنا
        return redirect()->route('gym.private_plan_sales.export', ['format' => $format]);
    }

    /** 🗑️ إعادة تعيين النماذج */
    private function resetPaymentForm()
    {
        $this->payment_amount = '';
        $this->payment_method = 'cash';
        $this->payment_note = '';
    }

    private function resetEditForm()
    {
        $this->editMode = false;
        $this->sale_id = null;
        $this->discount = 0;
        $this->notes = '';
        $this->selectedSale = null;
    }

    /** 📊 عرض الواجهة */
    public function render()
    {
        $query = PrivatePlanSale::with(['member', 'plan', 'trainer']);

        // البحث
        if ($this->search) {
            $query->whereHas('member', function ($q) {
                $q->where('full_name', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%');
            })->orWhereHas('plan', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            });
        }

        // الفلاتر
        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterPaymentStatus !== 'all') {
            $query->where('payment_status', $this->filterPaymentStatus);
        }

        if ($this->filterTrainer !== 'all') {
            $query->where('trainer_id', $this->filterTrainer);
        }

        // التاريخ
        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        $sales = $query->latest()->paginate($this->perPage);
        $trainers = Trainer::where('status','active' )->get();

        return view('livewire.gym.manage-private-plan-sales', [
            'sales' => $sales,
            'trainers' => $trainers
        ]);
    }
}