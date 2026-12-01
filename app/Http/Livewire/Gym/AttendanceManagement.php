<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Gym\Attendance;
use App\Models\Gym\Member; // عدّل المسار لو موديل العضو في namespace مختلف

class AttendanceManagement extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::ATTENDANCE;

    use WithPagination;

    // ===== فلاتر البحث =====
    public $search    = '';
    public $member_id = null;
    public $date_from = null;
    public $date_to   = null;
    public $source    = null;

    // ===== فورم إضافة حضور يدوي =====
    public $form_member_id  = null;
    public $form_checkin_at = null;
    public $form_source     = 'manual';

    // قائمة الأعضاء للاختيارات
    public $members = [];

    protected $paginationTheme = 'bootstrap';

    // ربط الفلاتر بالـ Query String
    protected $queryString = [
        'search'    => ['except' => ''],
        'member_id' => ['except' => null],
        'date_from' => ['except' => null],
        'date_to'   => ['except' => null],
        'source'    => ['except' => null],
    ];

    // قواعد التحقق لفورم الإضافة
    protected $rules = [
        'form_member_id'  => 'required|exists:members,id', // غيّر اسم الجدول لو عندك gym_members
        'form_checkin_at' => 'nullable|date',
        'form_source'     => 'required|string|max:50',
    ];

    protected function messages(): array
    {
        return [
            'form_member_id.required'  => __('يجب اختيار العضو'),
            'form_member_id.exists'    => __('العضو المحدد غير صحيح'),
            'form_checkin_at.date'     => __('صيغة وقت الحضور غير صحيحة'),
            'form_source.required'     => __('يجب اختيار مصدر الحضور'),
        ];
    }

    public function mount(): void
    {
        // تحميل الأعضاء للاختيار في الفلاتر والفورم
        $this->members = Member::select('id', 'first_name', 'last_name', 'code')
            ->orderBy('first_name')
            ->get();
    }

    // عند تغيير أي فلتر نرجع لأول صفحة
    public function updating($field): void
    {
        if (in_array($field, ['search', 'member_id', 'date_from', 'date_to', 'source'])) {
            $this->resetPage();
        }
    }

    // حفظ حضور جديد (إدخال يدوي)
    public function save(): void
    {
        $validated = $this->validate();

        Attendance::create([
            'member_id'  => $validated['form_member_id'],
            'checkin_at' => $validated['form_checkin_at'] ?: now(),
            'source'     => $validated['form_source'],
        ]);

        session()->flash('success', __('gym_trans.attendance_created_success'));

        // تفريغ الفورم
        $this->reset(['form_member_id', 'form_checkin_at']);
        $this->form_source = 'manual';

        // رجوع لأول صفحة بعد الإضافة
        $this->resetPage();
    }

    public function render()
    {
        $attendances = Attendance::with('member')
            // بحث بالاسم أو الكود
            ->when($this->search, function ($q) {
                $q->whereHas('member', function ($mq) {
                    $mq->where('first_name', 'like', '%' . $this->search . '%')
                       ->orWhere('last_name', 'like', '%' . $this->search . '%')
                       ->orWhere('code', 'like', '%' . $this->search . '%');
                });
            })
            // فلتر عضو
            ->when($this->member_id, fn ($q) =>
                $q->where('member_id', $this->member_id)
            )
            // فلتر مصدر
            ->when($this->source, fn ($q) =>
                $q->where('source', $this->source)
            )
            // من تاريخ
            ->when($this->date_from, fn ($q) =>
                $q->whereDate('checkin_at', '>=', $this->date_from)
            )
            // إلى تاريخ
            ->when($this->date_to, fn ($q) =>
                $q->whereDate('checkin_at', '<=', $this->date_to)
            )
            ->orderByDesc('checkin_at')
            ->paginate(15);

        return view('livewire.gym.attendance-management', [
            'attendances' => $attendances,
        ]);
    }
}
