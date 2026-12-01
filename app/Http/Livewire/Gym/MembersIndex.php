<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use App\Models\Gym\Member;
use App\Models\Gym\Trainer;
use App\Models\Gym\GymClass;
use App\Models\Gym\Payment;
use App\Models\Gym\Attendance;
use App\Models\Gym\MembershipPlan;

class MembersIndex extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::MEMBERS;

    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    // 🧩 المتغيرات العامة
    public $activeTab = 'overview';
    public $modal = null;
    public $confirmingDelete = false;
    public $editId = null;
    public $deleteType = null;
    public $deleteId = null;

    // 📋 النماذج المتعددة داخل نفس الكومبوننت
    public $form = [
        'member' => [],
        'plan' => [],
        'class' => [],
        'payment' => [],
    ];

    // 🧠 بيانات البحث والفلاتر
    public $memberSearch = '';
    public $memberStatusFilter = '';
    public $planSearch = '';
    public $trainerSearch = '';
    public $attendanceSearch = '';
    public $attendanceDate;
    public $classDate;
    public $classTrainerId;
    public $paymentDateFrom;
    public $paymentDateTo;
    public $paymentMethod;

    // 📊 بيانات الإحصائيات
    public $stats = [];
    public $activity = [];

    // 📦 بيانات القوائم
    public $plansAll = [];
    public $trainersList = [];

    public function mount()
    {
        $this->plansAll = MembershipPlan::where('status', 'active')->get();
        $this->trainersList = Trainer::where('status', 'active')->get();

        $this->loadStats();
        $this->loadActivity();
    }

    public function loadStats()
    {
        $this->stats = [
            'active_members' => Member::where('status', 'active')->count(),
            'today_checkins' => Attendance::whereDate('checkin_at', today())->count(),
            'month_revenue'  => Payment::whereMonth('date', now()->month)->sum('amount'),
            'classes_today'  => GymClass::whereDate('start_time', today())->count(),
        ];
    }

    public function loadActivity()
    {
        $this->activity = collect(range(1, 8))->map(function ($i) {
            return [
                'title' => "نشاط رقم $i",
                'detail' => 'تم تسجيل حضور أو دفع أو تعديل بيانات.',
                'time' => now()->subMinutes($i * 10)->format('H:i'),
            ];
        })->toArray();
    }

    // 🔹 فتح مودال
    public function openModal($type)
    {
        $this->resetValidation();
        $this->editId = null;
        $this->form = [
            'member' => [],
            'plan' => [],
            'class' => [],
            'payment' => [],
        ];
        $this->modal = $type;
    }

    public function closeModal()
    {
        $this->modal = null;
    }

    // 🧩 إضافة عضو جديد
    public function saveMember()
    {
        $this->validate([
            'form.member.name' => 'required|string|max:255',
            'form.member.phone' => 'required|string|max:20',
            'form.member.gender' => 'required|string',
        ]);

        Member::updateOrCreate(
            ['id' => $this->editId],
            [
                'first_name' => $this->form['member']['name'],
                'phone' => $this->form['member']['phone'],
                'gender' => $this->form['member']['gender'],
                'join_date' => $this->form['member']['start_date'] ?? now(),
                'status' => 'active',
                'notes' => $this->form['member']['notes'] ?? '',
            ]
        );

        session()->flash('success', __('gym_trans.saved_success'));
        $this->closeModal();
    }

    // 🧩 حفظ اشتراك
    public function savePlan()
    {
        $this->validate([
            'form.plan.name' => 'required|string|max:255',
            'form.plan.price' => 'required|numeric|min:1',
            'form.plan.duration_days' => 'required|integer|min:1',
        ]);

        MembershipPlan::updateOrCreate(
            ['id' => $this->editId],
            $this->form['plan']
        );

        session()->flash('success', __('gym_trans.saved_success'));
        $this->closeModal();
    }

    // 🧩 حفظ حصة
    public function saveClass()
    {
        $this->validate([
            'form.class.name' => 'required|string|max:255',
            'form.class.trainer_id' => 'required|exists:trainers,id',
            'form.class.start_time' => 'required',
            'form.class.end_time' => 'required',
        ]);

        GymClass::updateOrCreate(
            ['id' => $this->editId],
            $this->form['class']
        );

        session()->flash('success', __('gym_trans.saved_success'));
        $this->closeModal();
    }

    // 🧩 حفظ دفعة
    public function savePayment()
    {
        $this->validate([
            'form.payment.member_id' => 'required|exists:members,id',
            'form.payment.amount' => 'required|numeric|min:1',
            'form.payment.method' => 'required|string',
            'form.payment.date' => 'required|date',
        ]);

        Payment::create($this->form['payment']);

        session()->flash('success', __('gym_trans.saved_success'));
        $this->closeModal();
    }

    // 🗑️ تأكيد الحذف
    public function confirmDelete($type, $id)
    {
        $this->confirmingDelete = true;
        $this->deleteType = $type;
        $this->deleteId = $id;
    }

    // 🗑️ تنفيذ الحذف
    public function deleteConfirmed()
    {
        $map = [
            'member' => Member::class,
            'plan' => MembershipPlan::class,
            'class' => GymClass::class,
            'payment' => Payment::class,
            'attendance' => Attendance::class,
            'trainer' => Trainer::class,
        ];

        if (isset($map[$this->deleteType])) {
            $map[$this->deleteType]::find($this->deleteId)?->delete();
        }

        $this->confirmingDelete = false;
        session()->flash('success', __('gym_trans.deleted_success'));
    }

    public function render()
    {
        return view('livewire.gym.members-index', [
            'members' => Member::when($this->memberSearch, fn($q) =>
                $q->where('first_name', 'like', "%{$this->memberSearch}%")
                  ->orWhere('last_name', 'like', "%{$this->memberSearch}%")
                  ->orWhere('phone', 'like', "%{$this->memberSearch}%")
            )->paginate(10),

            'plans' => MembershipPlan::when($this->planSearch, fn($q) =>
                $q->where('name', 'like', "%{$this->planSearch}%")
            )->paginate(9),

            'classes' => GymClass::when($this->classTrainerId, fn($q) =>
                $q->where('trainer_id', $this->classTrainerId)
            )->paginate(10),

            'trainers' => Trainer::when($this->trainerSearch, fn($q) =>
                $q->where('name', 'like', "%{$this->trainerSearch}%")
            )->paginate(9),

            'attendance' => Attendance::latest()->paginate(10),

            'payments' => Payment::latest()->paginate(10),
        ]);
    }
}