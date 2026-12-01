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
use App\Models\Gym\Trainer;
use App\Services\Gym\SubscriptionService;
use App\Support\GymPermissions;
use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

/** Report center: each report is an independent card built from set-based aggregates. */
class ReportCenter extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = GymPermissions::REPORTS;

    public string $period = 'month';
    public ?string $date_from = null;
    public ?string $date_to = null;

    public function mount(): void
    {
        $this->setPeriod('month');
    }

    public function setPeriod(string $period): void
    {
        $today = today();
        $this->period = $period;
        [$from, $to] = match ($period) {
            'today' => [$today, $today],
            'week' => [$today->copy()->startOfWeek(), $today],
            'quarter' => [$today->copy()->subMonths(3)->addDay(), $today],
            'year' => [$today->copy()->startOfYear(), $today],
            default => [$today->copy()->startOfMonth(), $today],
        };
        $this->date_from = $from->toDateString();
        $this->date_to = $to->toDateString();
    }

    public function updatedDateFrom(): void
    {
        $this->period = 'custom';
    }

    public function updatedDateTo(): void
    {
        $this->period = 'custom';
    }

    /** Streams one report card as CSV. */
    public function export(string $report)
    {
        $data = $this->reports();
        abort_unless(isset($data[$report]['rows']), 404);

        $rows = $data[$report]['rows'];
        $filename = "irondesk-{$report}-{$this->date_from}_{$this->date_to}.csv";

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel/Arabic
            if ($rows) {
                fputcsv($out, array_keys($rows[0]));
            }
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function reports(): array
    {
        $from = Carbon::parse($this->date_from ?: today())->startOfDay();
        $to = Carbon::parse($this->date_to ?: today())->endOfDay();
        if ($from->gt($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }
        $d = [$from->toDateString(), $to->toDateString()];

        // Revenue
        $byMethod = Payment::whereBetween('date', $d)->select('method', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as n'))
            ->groupBy('method')->orderByDesc('total')->get();
        $revenueTotal = (float) $byMethod->sum('total');
        $dailyRevenue = Payment::whereBetween('date', $d)->selectRaw('date, SUM(amount) as total')->groupBy('date')->orderBy('date')->pluck('total', 'date');

        // Expenses
        $byCategory = Expense::whereBetween('expense_date', $d)->select('category', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as n'))
            ->groupBy('category')->orderByDesc('total')->get();
        $expenseTotal = (float) $byCategory->sum('total');

        // Plan sales
        $planSales = MemberSubscription::whereBetween('created_at', [$from, $to])
            ->select('plan_id', DB::raw('COUNT(*) as n'), DB::raw('SUM(total) as revenue'), DB::raw('SUM(paid_amount) as paid'))
            ->groupBy('plan_id')->orderByDesc('revenue')->get();
        $planNames = SubscriptionPlan::whereIn('id', $planSales->pluck('plan_id'))->pluck('name', 'id');

        // Attendance by weekday (Saturday-first week)
        $dailyVisits = Attendance::whereBetween('checkin_at', [$from, $to])
            ->selectRaw('DATE(checkin_at) as d, COUNT(*) as c')->groupBy('d')->pluck('c', 'd');
        $weekdays = [];
        foreach (range(0, 6) as $i) {
            $weekdays[$i] = ['label' => Carbon::now()->startOfWeek(Carbon::SATURDAY)->addDays($i)->translatedFormat('D'), 'value' => 0];
        }
        foreach ($dailyVisits as $date => $count) {
            $weekdays[(Carbon::parse($date)->dayOfWeek + 1) % 7]['value'] += (int) $count;
        }

        // Receivables
        $debtors = SalesTransaction::with('member:id,first_name,last_name,phone,code')
            ->where('remaining_amount', '>', 0)->orderByDesc('remaining_amount')->limit(8)->get();

        // PT by trainer
        $pt = PrivatePlanSale::whereBetween('created_at', [$from, $to])
            ->select('trainer_id', DB::raw('COUNT(*) as n'), DB::raw('SUM(total) as revenue'))
            ->groupBy('trainer_id')->orderByDesc('revenue')->get();
        $trainers = Trainer::whereIn('id', $pt->pluck('trainer_id')->filter())->get()->keyBy('id');

        // Staff leaderboard
        $staff = SalesTransaction::whereBetween('created_at', [$from, $to])
            ->select('sales_user_id', DB::raw('COUNT(*) as n'), DB::raw('SUM(total) as revenue'))
            ->groupBy('sales_user_id')->orderByDesc('revenue')->limit(6)->get();
        $staffNames = User::whereIn('id', $staff->pluck('sales_user_id')->filter())->pluck('name', 'id');

        $movement = [
            'new_members' => Member::whereBetween('created_at', [$from, $to])->count(),
            'new_subs' => MemberSubscription::whereBetween('created_at', [$from, $to])->count(),
            'expired' => MemberSubscription::whereBetween('end_date', $d)->whereDate('end_date', '<', today())->count(),
            'frozen' => MemberSubscription::where('status', SubscriptionService::FROZEN)->count(),
            'visits' => (int) $dailyVisits->sum(),
            'unique_visitors' => Attendance::whereBetween('checkin_at', [$from, $to])->distinct()->count('member_id'),
        ];

        return [
            'revenue' => [
                'total' => $revenueTotal,
                'byMethod' => $byMethod,
                'daily' => $dailyRevenue,
                'rows' => $byMethod->map(fn ($r) => ['method' => $r->method, 'transactions' => $r->n, 'total' => round($r->total, 2)])->all(),
            ],
            'expenses' => [
                'total' => $expenseTotal,
                'byCategory' => $byCategory,
                'rows' => $byCategory->map(fn ($r) => ['category' => $r->category, 'entries' => $r->n, 'total' => round($r->total, 2)])->all(),
            ],
            'pnl' => [
                'revenue' => $revenueTotal,
                'expenses' => $expenseTotal,
                'net' => $revenueTotal - $expenseTotal,
                'margin' => $revenueTotal > 0 ? round(($revenueTotal - $expenseTotal) / $revenueTotal * 100, 1) : 0,
                'rows' => [['revenue' => $revenueTotal, 'expenses' => $expenseTotal, 'net' => $revenueTotal - $expenseTotal]],
            ],
            'plans' => [
                'items' => $planSales->map(fn ($r) => ['name' => $planNames[$r->plan_id] ?? '#'.$r->plan_id, 'n' => (int) $r->n, 'revenue' => (float) $r->revenue, 'paid' => (float) $r->paid])->all(),
                'rows' => $planSales->map(fn ($r) => ['plan' => $planNames[$r->plan_id] ?? $r->plan_id, 'sold' => $r->n, 'revenue' => round($r->revenue, 2), 'collected' => round($r->paid, 2)])->all(),
            ],
            'attendance' => [
                'weekdays' => array_values($weekdays),
                'rows' => collect($dailyVisits)->map(fn ($c, $day) => ['date' => $day, 'visits' => $c])->values()->all(),
            ],
            'receivables' => [
                'items' => $debtors,
                'total' => (float) SalesTransaction::sum('remaining_amount') + (float) PrivatePlanSale::sum('remaining_amount'),
                'rows' => $debtors->map(fn ($s) => ['invoice' => $s->invoice_number, 'member' => $s->member->full_name ?? '', 'phone' => $s->member->phone ?? '', 'due' => $s->remaining_amount])->all(),
            ],
            'pt' => [
                'items' => $pt->map(fn ($r) => ['name' => $trainers[$r->trainer_id]->name ?? '—', 'n' => (int) $r->n, 'revenue' => (float) $r->revenue])->all(),
                'rows' => $pt->map(fn ($r) => ['trainer' => $trainers[$r->trainer_id]->name ?? '', 'packages' => $r->n, 'revenue' => round($r->revenue, 2)])->all(),
            ],
            'staff' => [
                'items' => $staff->map(fn ($r) => ['name' => $staffNames[$r->sales_user_id] ?? '—', 'n' => (int) $r->n, 'revenue' => (float) $r->revenue])->all(),
                'rows' => $staff->map(fn ($r) => ['staff' => $staffNames[$r->sales_user_id] ?? '', 'invoices' => $r->n, 'revenue' => round($r->revenue, 2)])->all(),
            ],
            'movement' => $movement + ['rows' => [$movement]],
        ];
    }

    public function render()
    {
        return view('livewire.gym.report-center', ['r' => $this->reports()]);
    }
}
