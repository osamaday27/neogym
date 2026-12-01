<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use App\Models\Gym\GymClass;
use App\Models\Gym\Trainer;

class ClassesManagement extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::TRAINERS;

    use WithPagination;

    // ===== فلاتر الجدول =====
    public string $search = '';
    public ?int $filter_trainer_id = null;
    public ?string $filter_weekday = null;

    // قائمة المدربين (تستخدم في الفلاتر والفورم)
    public $trainers = [];

    // ===== حقول الفورم (إضافة / تعديل) =====
    public ?int $class_id = null;      // null = إضافة, otherwise = تعديل
    public string $name = '';
    public ?int $trainer_id = null;
    public string $room = '';
    public ?int $capacity = null;
    public string $weekday = '';
    public string $start_time = '';
    public string $end_time = '';
    public ?string $notes = null;

    // إظهار/إخفاء كارت الفورم داخل التاب
    public bool $showForm = false;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search'            => ['except' => ''],
        'filter_trainer_id' => ['except' => null],
        'filter_weekday'    => ['except' => null],
    ];

    protected $listeners = [
        'deleteConfirmed' => 'deleteClass',
    ];

    public function mount(): void
    {
        $this->trainers = Trainer::select('id', 'first_name', 'last_name')
            ->orderBy('first_name')
            ->get();
    }

    public function updating($field): void
    {
        if (in_array($field, ['search', 'filter_trainer_id', 'filter_weekday'])) {
            $this->resetPage();
        }
    }

    protected function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255'],
            'trainer_id'  => ['required', 'exists:gym_trainers,id'],
            'room'        => ['nullable', 'string', 'max:255'],
            'capacity'    => ['required', 'integer', 'min:1'],
            'weekday'     => [
                'required',
                Rule::in(['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday']),
            ],
            'start_time'  => ['required', 'date_format:H:i'],
            'end_time'    => ['required', 'date_format:H:i', 'after:start_time'],
            'notes'       => ['nullable', 'string', 'max:500'],
        ];
    }

    protected function messages(): array
    {
        return [
            'name.required'          => __('gym_trans.class_name_required'),
            'trainer_id.required'    => __('gym_trans.trainer_required'),
            'trainer_id.exists'      => __('gym_trans.trainer_invalid'),
            'capacity.required'      => __('gym_trans.capacity_required'),
            'capacity.integer'       => __('gym_trans.capacity_integer'),
            'capacity.min'           => __('gym_trans.capacity_min'),
            'weekday.required'       => __('gym_trans.weekday_required'),
            'weekday.in'             => __('gym_trans.weekday_invalid'),
            'start_time.required'    => __('gym_trans.start_time_required'),
            'start_time.date_format' => __('gym_trans.start_time_format'),
            'end_time.required'      => __('gym_trans.end_time_required'),
            'end_time.after'         => __('gym_trans.end_time_after'),
        ];
    }

    // ===== إدارة الفورم =====
    public function resetForm(): void
    {
        $this->class_id   = null;
        $this->name       = '';
        $this->trainer_id = null;
        $this->room       = '';
        $this->capacity   = null;
        $this->weekday    = '';
        $this->start_time = '';
        $this->end_time   = '';
        $this->notes      = null;
    }

    public function openCreateForm(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function editClass(int $id): void
    {
        $class = GymClass::findOrFail($id);

        $this->class_id   = $class->id;
        $this->name       = $class->name;
        $this->trainer_id = $class->trainer_id;
        $this->room       = (string) ($class->room ?? '');
        $this->capacity   = $class->capacity;
        $this->weekday    = $class->weekday ?? '';
        $this->start_time = substr((string) $class->start_time, 0, 5); // H:i
        $this->end_time   = substr((string) $class->end_time, 0, 5);   // H:i
        $this->notes      = $class->notes;

        $this->showForm = true;
    }

    public function save(): void
    {
        $data = $this->validate();

        if ($this->class_id) {
            $class = GymClass::findOrFail($this->class_id);
            $class->update($data);
            $msg = __('gym_trans.class_updated_success');
        } else {
            GymClass::create($data);
            $msg = __('gym_trans.class_created_success');
        }

        session()->flash('success', $msg);

        $this->resetForm();
        $this->showForm = false;
        $this->resetPage();
    }

    public function cancelForm(): void
    {
        $this->resetForm();
        $this->showForm = false;
    }

    // ===== الحذف =====
    public function deleteClass(int $id): void
    {
        $class = GymClass::find($id);

        if ($class) {
            $class->delete();
        }

        session()->flash('success', __('gym_trans.class_deleted_success'));
        $this->resetPage();
    }

    public function render()
    {
        $classes = GymClass::with('trainer')
            ->when($this->search, fn($q) =>
                $q->where('name', 'like', '%'.$this->search.'%')
            )
            ->when($this->filter_trainer_id, fn($q) =>
                $q->where('trainer_id', $this->filter_trainer_id)
            )
            ->when($this->filter_weekday, fn($q) =>
                $q->where('weekday', $this->filter_weekday)
            )
            ->orderBy('weekday')
            ->orderBy('start_time')
            ->paginate(10);

        return view('livewire.gym.classes-management', [
            'classes' => $classes,
        ]);
    }
}
