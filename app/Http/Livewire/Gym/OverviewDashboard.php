<?php

namespace App\Http\Livewire\Gym;

use App\Models\Gym\Attendance;
use App\Models\Gym\Expense;
use App\Models\Gym\Member;
use App\Models\Gym\MemberSubscription;
use App\Models\Gym\Payment;
use App\Models\Gym\PrivatePlanSale;
use App\Models\Gym\SalesTransaction;
use App\Models\Gym\SubscriptionPlan;
use App\Services\Gym\SubscriptionService;
use App\Support\GymPermissions;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

/** Executive KPI dashboard. All aggregates are set-based (no per-row queries). */
class OverviewDashboard extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = GymPermissions::DASHBOARD;

    public function render()
    {
        $today = today();
        $monthStart = $today->copy()->startOfMonth();
        $lastMonthStart = $monthStart->copy()->subMonth();
        $lastMonthSameDay = $lastMonthStart->copy()->addDays($today->day - 1)->min($monthStart->copy()->subDay());

        $revenueMonth = (float) Payment::whereBetween('date', [$monthStart->toDateString(), $today->toDateString()])->sum('amount');
        $revenueLastMonth = (float) Payment::whereBetween('date', [$lastMonthStart->toDateString(), $lastMonthSameDay->toDateString()])->sum('amount');
        $expensesMonth = (float) Expense::whereBetween('expense_date', [$monthStart->toDateString(), $today->toDateString()])->sum('amount');

        $activeSubs = MemberSubscription::where('status', 'active')->whereDate('end_date', '>=', $today);

        $kpis = [
            'active_members' => Member::where('status', 'active')->count(),
            'new_members' => Member::where('created_at', '>=', $monthStart)->count(),
            'active_subs' => (clone $activeSubs)->count(),
            'expiring' => (clone $activeSubs)->whereDate('end_date', '<=', $today->copy()->addDays(7))->count(),
            'frozen' => MemberSubscription::where('status', SubscriptionService::FROZEN)->count(),
            'checkins_today' => Attendance::whereBetween('checkin_at', [$today->copy()->startOfDay(), $today->copy()->endOfDay()])->count(),
            'revenue_month' => $revenueMonth,
            'revenue_trend' => $revenueLastMonth > 0 ? round(($revenueMonth - $revenueLastMonth) / $revenueLastMonth * 100, 1) : null,
            'expenses_month' => $expensesMonth,
            'net_month' => $revenueMonth - $expensesMonth,
            'receivables' => (float) SalesTransaction::sum('remaining_amount') + (float) PrivatePlanSale::sum('remaining_amount'),
        ];

        return view('livewire.gym.overview-dashboard', [
            'kpis' => $kpis,
            'revenueSeries' => $this->revenueByMonth($today, 6),
            'checkinSeries' => $this->checkinsByDay($today, 14),
            'statusMix' => $this->subscriptionMix($today),
            'topPlans' => $this->topPlans($today),
            'expiringList' => (clone $activeSubs)->with(['member:id,first_name,last_name,code,phone', 'plan:id,name'])
                ->whereDate('end_date', '<=', $today->copy()->addDays(7))->orderBy('end_date')->limit(6)->get(),
            'recentSales' => SalesTransaction::with(['member:id,first_name,last_name', 'subscription.plan:id,name'])->latest()->limit(6)->get(),
            'recentCheckins' => Attendance::with('member:id,first_name,last_name,code')->latest('checkin_at')->limit(6)->get(),
        ]);
    }

    /** @return array<int, array{label:string, value:float}> */
    private function revenueByMonth(Carbon $today, int $months): array
    {
        $from = $today->copy()->startOfMonth()->subMonths($months - 1);
        $daily = Payment::where('date', '>=', $from->toDateString())
            ->selectRaw('date, SUM(amount) as total')->groupBy('date')->pluck('total', 'date');

        $series = [];
        for ($i = 0; $i < $months; $i++) {
            $m = $from->copy()->addMonths($i);
            $series[$m->format('Y-m')] = ['label' => $m->translatedFormat('M'), 'value' => 0.0];
        }
        foreach ($daily as $date => $total) {
            $key = Carbon::parse($date)->format('Y-m');
            if (isset($series[$key])) {
                $series[$key]['value'] += (float) $total;
            }
        }

        return array_values($series);
    }

    private function checkinsByDay(Carbon $today, int $days): array
    {
        $from = $today->copy()->subDays($days - 1)->startOfDay();
        $counts = Attendance::where('checkin_at', '>=', $from)
            ->selectRaw('DATE(checkin_at) as d, COUNT(*) as c')->groupBy('d')->pluck('c', 'd');

        $series = [];
        for ($i = 0; $i < $days; $i++) {
            $d = $from->copy()->addDays($i);
            $series[] = ['label' => $d->format('d'), 'value' => (int) ($counts[$d->toDateString()] ?? 0), 'today' => $d->isToday()];
        }

        return $series;
    }

    private function subscriptionMix(Carbon $today): array
    {
        $rows = MemberSubscription::query()->selectRaw("
                SUM(CASE WHEN status = 'active' AND end_date >= ? THEN 1 ELSE 0 END) as active,
                SUM(CASE WHEN status = 'paused' THEN 1 ELSE 0 END) as frozen,
                SUM(CASE WHEN status = 'expired' OR (status = 'active' AND end_date < ?) THEN 1 ELSE 0 END) as expired
            ", [$today->toDateString(), $today->toDateString()])->first();

        return [
            ['key' => 'active', 'label' => app()->getLocale() === 'ar' ? 'نشط' : 'Active', 'value' => (int) $rows->active, 'color' => '#F97316'],
            ['key' => 'frozen', 'label' => app()->getLocale() === 'ar' ? 'مجمد' : 'Frozen', 'value' => (int) $rows->frozen, 'color' => '#0EA5E9'],
            ['key' => 'expired', 'label' => app()->getLocale() === 'ar' ? 'منتهي' : 'Expired', 'value' => (int) $rows->expired, 'color' => '#1E293B'],
        ];
    }

    private function topPlans(Carbon $today): array
    {
        $counts = MemberSubscription::where('created_at', '>=', $today->copy()->subDays(90))
            ->select('plan_id', DB::raw('COUNT(*) as c'), DB::raw('SUM(total) as revenue'))
            ->groupBy('plan_id')->orderByDesc('c')->limit(5)->get();
        $plans = SubscriptionPlan::whereIn('id', $counts->pluck('plan_id'))->pluck('name', 'id');

        return $counts->map(fn ($r) => ['name' => $plans[$r->plan_id] ?? '#'.$r->plan_id, 'count' => (int) $r->c, 'revenue' => (float) $r->revenue])->all();
    }
}
