<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Gym\Expense;

class ExpensesManagement extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::FINANCE;

    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // فلاتر
    public string $search      = '';
    public ?string $filter_category = null;
    public ?string $filter_method   = null;
    public ?string $date_from  = null;
    public ?string $date_to    = null;
    public ?float $min_amount  = null;
    public ?float $max_amount  = null;

    // فورم الإضافة / التعديل
    public ?int $expense_id    = null;
    public ?string $expense_date = null;
    public ?string $category   = null;
    public ?string $title      = null;
    public ?float $amount      = null;
    public ?string $method     = null;
    public ?string $notes      = null;

    public bool $showForm      = false;

    protected $queryString = [
        'search'         => ['except' => ''],
        'filter_category'=> ['except' => null],
        'filter_method'  => ['except' => null],
        'date_from'      => ['except' => null],
        'date_to'        => ['except' => null],
    ];

    protected $listeners = [
        'deleteConfirmed' => 'delete',
    ];

    public function mount(): void
    {
        // افتراضيًا: اليوم
        $this->expense_date = now()->toDateString();
        $this->method       = Expense::METHOD_CASH;
        $this->category     = Expense::CATEGORY_OPERATIONAL;
    }

    // لما أي فلتر يتغير نرجع لأول صفحة
    public function updating($field): void
    {
        if (in_array($field, [
            'search', 'filter_category', 'filter_method',
            'date_from', 'date_to', 'min_amount', 'max_amount',
        ], true)) {
            $this->resetPage();
        }
    }

    protected function rules(): array
    {
        return [
            'expense_date' => ['required', 'date'],
            'category'     => ['required', 'string', 'max:50'],
            'title'        => ['required', 'string', 'max:190'],
            'amount'       => ['required', 'numeric', 'min:0.01'],
            'method'       => ['required', 'string', 'max:20'],
            'notes'        => ['nullable', 'string'],
        ];
    }

    protected function messages(): array
    {
        return [
            'expense_date.required' => __('gym_trans.expense_date_required'),
            'expense_date.date'     => __('gym_trans.expense_date_invalid'),

            'category.required'     => __('gym_trans.expense_category_required'),
            'title.required'        => __('gym_trans.expense_title_required'),
            'amount.required'       => __('gym_trans.expense_amount_required'),
            'amount.numeric'        => __('gym_trans.expense_amount_numeric'),
            'amount.min'            => __('gym_trans.expense_amount_min'),
            'method.required'       => __('gym_trans.expense_method_required'),
        ];
    }

    /** فتح فورم إضافة جديدة */
    public function openCreateForm(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    /** تحميل بيانات Expense للتعديل */
    public function editExpense(int $id): void
    {
        $expense = Expense::findOrFail($id);

        $this->expense_id   = $expense->id;
        $this->expense_date = optional($expense->expense_date)->format('Y-m-d');
        $this->category     = $expense->category;
        $this->title        = $expense->title;
        $this->amount       = (float) $expense->amount;
        $this->method       = $expense->method;
        $this->notes        = $expense->notes;

        $this->showForm = true;
    }

    /** حفظ (إضافة / تعديل) */
    public function save(): void
    {
        $data = $this->validate();

        $data['user_id'] = auth()->id();

        if ($this->expense_id) {
            $expense = Expense::findOrFail($this->expense_id);
            $expense->update($data);
            session()->flash('success', __('gym_trans.expense_updated_success'));
        } else {
            Expense::create($data);
            session()->flash('success', __('gym_trans.expense_created_success'));
        }

        $this->resetForm();
        $this->showForm = false;
    }

    /** الحذف بعد تأكيد SweetAlert */
    public function delete(int $id): void
    {
         $expense = Expense::find($id);

    if ($expense) {
        $expense->delete();
        session()->flash('success', __('gym_trans.expense_deleted_success'));
    }
}

    public function cancelForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    protected function resetForm(): void
    {
        $this->reset([
            'expense_id',
            'title',
            'amount',
            'notes',
        ]);

        $this->expense_date = now()->toDateString();
        $this->category     = Expense::CATEGORY_OPERATIONAL;
        $this->method       = Expense::METHOD_CASH;
    }

    public function render()
    {
        $expenses = Expense::query()
            ->with('user')
            ->when($this->search, function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('notes', 'like', '%' . $this->search . '%');
            })
            ->when($this->filter_category, fn($q) => $q->where('category', $this->filter_category))
            ->when($this->filter_method, fn($q) => $q->where('method', $this->filter_method))
            ->when($this->date_from, fn($q) => $q->whereDate('expense_date', '>=', $this->date_from))
            ->when($this->date_to, fn($q) => $q->whereDate('expense_date', '<=', $this->date_to))
            ->when($this->min_amount, fn($q) => $q->where('amount', '>=', $this->min_amount))
            ->when($this->max_amount, fn($q) => $q->where('amount', '<=', $this->max_amount))
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->paginate(10);

        return view('livewire.gym.expenses-management', [
            'expenses' => $expenses,
        ]);
    }
}
