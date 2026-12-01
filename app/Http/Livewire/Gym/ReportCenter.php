<?php

namespace App\Http\Livewire\Gym;

use App\Models\Gym\Attendance;
use App\Models\Gym\Expense;
use App\Models\Gym\GymClass;
use App\Models\Gym\Member;
use App\Models\Gym\MemberSubscription;
use App\Models\Gym\Payment;
use Carbon\Carbon;
use Livewire\Component;

class ReportCenter extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::REPORTS;

    // نوع الفترة: today | week | month | custom
    public string $period = 'month';

    public ?string $date_from = null;

    public ?string $date_to = null;

    // KPIs
    public float $total_revenue = 0;

    public float $total_expenses = 0;

    public float $net_cash = 0;

    public int $members_count = 0;

    public int $new_members_count = 0;

    public int $checkins_count = 0;

    public int $subscriptions_cnt = 0;

    public int $classes_cnt = 0;

    public function mount(): void
    {
        // افتراضياً ← هذا الشهر
        $this->applyQuickRange('month');
    }

    /** تغيير الفترة السريعة من الأزرار */
    public function setPeriod(string $period): void
    {
        $this->applyQuickRange($period);
        $this->loadMetrics();
    }

    /** لما يغيّر التواريخ اليدوية */
    public function updatedDateFrom(): void
    {
        $this->period = 'custom';
        $this->loadMetrics();
    }

    public function updatedDateTo(): void
    {
        $this->period = 'custom';
        $this->loadMetrics();
    }

    /** حساب الـ KPIs */
    protected function loadMetrics(): void
    {
        [$from, $to] = $this->getDateRange();

        // إجمالي الإيرادات من جدول المدفوعات
        $this->total_revenue = (float) Payment::query()
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
            ->sum('amount');

        // إجمالي المصروفات
        $this->total_expenses = (float) Expense::query()
            ->when($from, fn ($q) => $q->whereDate('expense_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('expense_date', '<=', $to))
            ->sum('amount');

        $this->net_cash = $this->total_revenue - $this->total_expenses;

        // عدد الأعضاء الكلي
        $this->members_count = Member::count();

        // الأعضاء الجدد في الفترة
        $this->new_members_count = Member::query()
            ->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to))
            ->count();

        // عدد الحضور في الفترة
        $this->checkins_count = Attendance::query()
            ->when($from, fn ($q) => $q->whereDate('checkin_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('checkin_at', '<=', $to))
            ->count();

        // عدد الاشتراكات (بدون تعقيد حالة نشط/منتهي)
        $this->subscriptions_cnt = MemberSubscription::count();

        // عدد الحصص المعرفة
        $this->classes_cnt = GymClass::count();
    }

    /** تحديد الفترة السريعة وضبط date_from / date_to */
    protected function applyQuickRange(string $period): void
    {
        $this->period = $period;

        $today = Carbon::today();

        if ($period === 'today') {
            $this->date_from = $today->toDateString();
            $this->date_to = $today->toDateString();
        } elseif ($period === 'week') {
            $this->date_from = $today->copy()->startOfWeek()->toDateString();
            $this->date_to = $today->copy()->endOfWeek()->toDateString();
        } elseif ($period === 'month') {
            $this->date_from = $today->copy()->startOfMonth()->toDateString();
            $this->date_to = $today->copy()->endOfMonth()->toDateString();
        } else {
            // custom → نخلي المستخدم يتحكم
            if (! $this->date_from) {
                $this->date_from = $today->copy()->startOfMonth()->toDateString();
            }
            if (! $this->date_to) {
                $this->date_to = $today->toDateString();
            }
        }

        $this->loadMetrics();
    }

    /** إرجاع الفترة الحالية */
    protected function getDateRange(): array
    {
        return [$this->date_from, $this->date_to];
    }

    public function render()
    {
        [$from, $to] = $this->getDateRange();

        // آخر 10 مدفوعات
        $payments = Payment::with('member')
            ->when($from, fn ($q) => $q->whereDate('date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('date', '<=', $to))
            ->orderByDesc('date')
            ->limit(10)
            ->get();

        // آخر 10 مصروفات
        $expenses = Expense::query()
            ->when($from, fn ($q) => $q->whereDate('expense_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('expense_date', '<=', $to))
            ->orderByDesc('expense_date')
            ->limit(10)
            ->get();

        // آخر 10 حضور
        $attendances = Attendance::with('member')
            ->when($from, fn ($q) => $q->whereDate('checkin_at', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('checkin_at', '<=', $to))
            ->orderByDesc('checkin_at')
            ->limit(10)
            ->get();

        return view('livewire.gym.report-center', [
            'payments' => $payments,
            'expenses' => $expenses,
            'attendances' => $attendances,
        ]);
    }
}
