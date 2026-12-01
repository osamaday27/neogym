<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Gym\Payment;
use App\Models\Gym\Member;
use Illuminate\Support\Facades\Auth;

class PaymentManagement extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::FINANCE;

    use WithPagination;

    // ===== فلاتر البحث =====
    public $search = '';
    public $member_id = null;
    public $method = null;
    public $date_from = null;
    public $date_to   = null;
    public $min_amount = null;
    public $max_amount = null;

    // ===== نموذج إضافة دفعة =====
    public $form_member_id = null;
    public $form_amount = null;
    public $form_method = 'cash';
    public $form_date = null;
    public $form_notes = null;

    // قائمة الأعضاء
    public $members = [];

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search'     => ['except' => ''],
        'member_id'  => ['except' => null],
        'method'     => ['except' => null],
        'date_from'  => ['except' => null],
        'date_to'    => ['except' => null],
        'min_amount' => ['except' => null],
        'max_amount' => ['except' => null],
    ];

    protected function rules(): array
    {
        return [
            'form_member_id' => 'required|exists:members,id', // عدّل اسم الجدول لو مختلف
            'form_amount'    => 'required|numeric|min:0.01',
            'form_method'    => 'required|string|max:50',
            'form_date'      => 'nullable|date',
            'form_notes'     => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'form_member_id.required' => __('gym_trans.payment_member_required'),
            'form_member_id.exists'   => __('gym_trans.payment_member_invalid'),
            'form_amount.required'    => __('gym_trans.payment_amount_required'),
            'form_amount.numeric'     => __('gym_trans.payment_amount_numeric'),
            'form_amount.min'         => __('gym_trans.payment_amount_min'),
            'form_method.required'    => __('gym_trans.payment_method_required'),
            'form_date.date'          => __('gym_trans.payment_date_invalid'),
        ];
    }

    public function mount(): void
    {
        $this->members = Member::select('id', 'first_name', 'last_name', 'code')
            ->orderBy('first_name')
            ->get();
    }

    public function updating($field): void
    {
        if (in_array($field, [
            'search', 'member_id', 'method',
            'date_from', 'date_to', 'min_amount', 'max_amount'
        ])) {
            $this->resetPage();
        }
    }

    public function save(): void
    {
        $data = $this->validate();

        Payment::create([
            'member_id' => $data['form_member_id'],
            'amount'    => $data['form_amount'],
            'method'    => $data['form_method'],
            'date'      => $data['form_date'] ?: now()->toDateString(),
            'notes'     => $data['form_notes'],
            'user_id'   => Auth::id(),
        ]);

        session()->flash('success', __('gym_trans.payment_created_success'));

        // تفريغ النموذج
        $this->reset(['form_member_id', 'form_amount', 'form_notes', 'form_date']);
        $this->form_method = 'cash';

        // رجوع لأول صفحة
        $this->resetPage();
    }

    public function render()
    {
        $payments = Payment::with(['member', 'user'])
            // بحث باسم أو كود العضو
            ->when($this->search, function ($q) {
                $q->whereHas('member', function ($mq) {
                    $mq->where('first_name', 'like', "%{$this->search}%")
                       ->orWhere('last_name', 'like', "%{$this->search}%")
                       ->orWhere('code', 'like', "%{$this->search}%");
                });
            })
            ->when($this->member_id, fn ($q) =>
                $q->where('member_id', $this->member_id)
            )
            ->when($this->method, fn ($q) =>
                $q->where('method', $this->method)
            )
            ->when($this->date_from, fn ($q) =>
                $q->whereDate('date', '>=', $this->date_from)
            )
            ->when($this->date_to, fn ($q) =>
                $q->whereDate('date', '<=', $this->date_to)
            )
            ->when($this->min_amount, fn ($q) =>
                $q->where('amount', '>=', $this->min_amount)
            )
            ->when($this->max_amount, fn ($q) =>
                $q->where('amount', '<=', $this->max_amount)
            )
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('livewire.gym.payment-management', [
            'payments' => $payments,
        ]);
    }
}
