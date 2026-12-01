<?php

namespace Database\Seeders;

use App\Models\Gym\Attendance;
use App\Models\Gym\Branch;
use App\Models\Gym\Coupon;
use App\Models\Gym\Expense;
use App\Models\Gym\GymClass;
use App\Models\Gym\Member;
use App\Models\Gym\MemberSubscription;
use App\Models\Gym\Offer;
use App\Models\Gym\Payment;
use App\Models\Gym\PrivatePlan;
use App\Models\Gym\PrivatePlanSale;
use App\Models\Gym\PrivateSession;
use App\Models\Gym\SubscriptionPlan;
use App\Models\Gym\Trainer;
use App\Services\Gym\SubscriptionService;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * 10 realistic demo records per module, spread over the last ~5 months so the
 * KPI dashboard and reports have meaningful trends. Idempotent: skips if already seeded.
 *
 *   php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    private const MARKER = 'DEMO000001';

    public function run(SubscriptionService $subscriptions): void
    {
        if (Member::withTrashed()->where('code', self::MARKER)->exists()) {
            $this->command?->info('Demo data already present — skipped.');

            return;
        }

        $this->call(RolesAndPermissionsSeeder::class);

        try {
            DB::transaction(fn () => $this->seedAll($subscriptions));
        } finally {
            Carbon::setTestNow();
        }

        $this->command?->info('IronDesk demo data seeded (10 records per module).');
    }

    private function seedAll(SubscriptionService $subscriptions): void
    {
        $today = today();
        $owner = User::whereHas('roles', fn ($q) => $q->where('name', 'owner'))->first() ?? User::first();

        // Staff (random passwords — printed once)
        $staff = collect([['أحمد سمير', 'receptionist'], ['منى عادل', 'accountant'], ['كريم فاروق', 'trainer']])->map(function ($s, $i) {
            $password = Str::random(12);
            $user = User::forceCreate([
                'name' => $s[0], 'email' => "demo.staff{$i}@irondesk.local", 'password' => Hash::make($password),
                'roles_name' => [$s[1]], 'Status' => 'Enabled', 'email_verified_at' => now(),
            ]);
            $user->assignRole($s[1]);
            $this->command?->line("  staff {$user->email} ({$s[1]}) password: {$password}");

            return $user;
        });
        $sellers = $staff->push($owner)->filter()->values();

        $branch = Branch::firstOrCreate(['code' => 'MAIN'], ['name' => 'الفرع الرئيسي', 'status' => 'active', 'phone' => '0223456789']);

        // Plans
        $plans = collect([
            ['شهري أساسي', 30, 450], ['شهري بلس', 30, 650], ['ربع سنوي', 90, 1200], ['نصف سنوي', 180, 2200],
            ['سنوي', 365, 4000], ['طلاب شهري', 30, 350], ['سيدات شهري', 30, 500], ['VIP شهري', 30, 1200],
            ['أسبوعي تجريبي', 7, 150], ['عائلي ربع سنوي', 90, 3000],
        ])->map(fn ($p) => SubscriptionPlan::create(['name' => $p[0], 'duration_days' => $p[1], 'price' => $p[2], 'status' => 'active', 'description' => 'Demo plan']));

        // Trainers
        $trainerNames = [['محمد', 'حسن', 'male', 'كمال أجسام'], ['سارة', 'علي', 'female', 'لياقة بدنية'], ['عمر', 'خالد', 'male', 'كروس فيت'], ['نور', 'إبراهيم', 'female', 'يوجا'],
            ['يوسف', 'محمود', 'male', 'ملاكمة'], ['ليلى', 'سعيد', 'female', 'زومبا'], ['طارق', 'فتحي', 'male', 'قوة'], ['هبة', 'مصطفى', 'female', 'بيلاتس'],
            ['مازن', 'رضا', 'male', 'سباحة'], ['دينا', 'وائل', 'female', 'تغذية']];
        $trainers = collect($trainerNames)->map(fn ($t, $i) => Trainer::create([
            'code' => sprintf('TR-D%03d', $i + 1), 'first_name' => $t[0], 'last_name' => $t[1], 'gender' => $t[2],
            'phone' => '010'.str_pad((string) (55500000 + $i * 7311), 8, '0', STR_PAD_LEFT), 'email' => "trainer{$i}@irondesk.local",
            'specialization' => $t[3], 'experience_years' => 2 + $i % 8, 'salary' => 6000 + $i * 500, 'commission_rate' => 10 + $i % 3 * 5,
            'status' => $i === 9 ? 'vacation' : 'active', 'branch_id' => $branch->id,
        ]));

        // Offers
        $offers = collect(range(1, 10))->map(fn ($i) => Offer::create([
            'name' => ['عرض الصيف', 'عرض رمضان', 'خصم الطلاب', 'عرض الجمعة السوداء', 'عرض العودة', 'عرض الأصدقاء', 'عرض الشتاء', 'عرض السنة الجديدة', 'عرض الافتتاح', 'خصم الشركات'][$i - 1],
            'type' => $i % 2 ? 'percentage' : 'fixed', 'value' => $i % 2 ? 5 + $i : 50 * $i,
            'start_date' => $today->copy()->subMonths(6), 'end_date' => $today->copy()->addMonths($i <= 7 ? 3 : -1),
            'status' => $i <= 7 ? 'active' : 'expired', 'description' => 'Demo offer',
        ]));

        // Coupons
        collect(range(1, 10))->each(fn ($i) => Coupon::create([
            'code' => sprintf('IRON%02d', $i * 5), 'name' => "كوبون خصم {$i}", 'discount_type' => $i % 3 ? 'fixed' : 'percentage',
            'discount_value' => $i % 3 ? 25 * $i : 10, 'usage_limit' => 50, 'usage_per_user' => 1, 'used_count' => 0,
            'start_date' => $today->copy()->subMonths(2), 'end_date' => $today->copy()->addMonths(2),
            'status' => $i === 10 ? 'inactive' : 'active', 'allow_with_offer' => $i % 2 === 0, 'created_by' => $owner?->id,
        ]));

        // Members
        $memberNames = [['أحمد', 'مصطفى', 'male'], ['فاطمة', 'حسين', 'female'], ['محمود', 'عبدالله', 'male'], ['ياسمين', 'شريف', 'female'], ['علي', 'جمال', 'male'],
            ['مريم', 'أشرف', 'female'], ['حسام', 'نبيل', 'male'], ['رنا', 'طارق', 'female'], ['خالد', 'سامي', 'male'], ['سلمى', 'هشام', 'female']];
        $members = collect($memberNames)->map(function ($m, $i) use ($branch, $today, $owner) {
            $joined = $today->copy()->subDays(150 - $i * 14);
            $member = Member::create([
                'code' => sprintf('DEMO%06d', $i + 1), 'first_name' => $m[0], 'last_name' => $m[1], 'gender' => $m[2],
                'birthdate' => $today->copy()->subYears(19 + $i * 2), 'phone' => '011'.str_pad((string) (20300000 + $i * 9137), 8, '0', STR_PAD_LEFT),
                'email' => "member{$i}@example.com", 'city' => ['القاهرة', 'الجيزة', 'الإسكندرية'][$i % 3], 'join_date' => $joined,
                'membership_type' => ['monthly', 'quarterly', 'yearly', 'vip'][$i % 4], 'status' => $i === 9 ? 'suspended' : 'active',
                'branch_id' => $branch->id, 'user_id' => $owner?->id, 'weight' => 60 + $i * 3, 'height' => 160 + $i * 2,
                'blood_type' => ['A+', 'O+', 'B+', 'AB+'][$i % 4], 'fitness_goals' => 'Demo', 'registration_source' => ['walk-in', 'facebook', 'referral'][$i % 3],
            ]);
            $member->forceFill(['created_at' => $joined, 'updated_at' => $joined])->save();

            return $member;
        });

        // Subscription sales — routed through the real service (invoice + payments + ledger)
        foreach ($members as $i => $member) {
            $plan = $plans[$i];
            $saleDay = $today->copy()->subDays([140, 120, 95, 75, 60, 40, 28, 14, 6, 2][$i]);
            Carbon::setTestNow($saleDay->copy()->setTime(10 + $i % 8, 15));
            $price = (float) $plan->price;
            $paid = $i % 4 === 3 ? round($price * .5) : ($i === 7 ? 0 : $price);
            $subscriptions->sell([
                'member_id' => $member->id, 'plan_id' => $plan->id, 'trainer_id' => $i % 3 === 0 ? $trainers[$i]->id : null,
                'offer_id' => $i % 3 === 1 ? $offers[0]->id : null, 'coupon_code' => $i === 5 ? 'IRON10' : null,
                'payments' => $paid > 0 ? [['amount' => $paid, 'method' => ['cash', 'visa', 'transfer'][$i % 3]]] : [],
            ], $sellers[$i % $sellers->count()]->id);
        }
        Carbon::setTestNow();

        // Lifecycle variety: expire past-due, freeze one current membership
        $subscriptions->expireDue();
        $toFreeze = MemberSubscription::where('status', 'active')->whereDate('end_date', '>', $today->copy()->addDays(10))->first();
        if ($toFreeze) {
            $subscriptions->freeze($toFreeze, 'Demo: travel');
        }

        // Attendance: realistic visit pattern over the last 30 days
        foreach ($members as $i => $member) {
            foreach (range(0, 29) as $d) {
                if (($d + $i) % (2 + $i % 3) === 0) {
                    Attendance::create(['member_id' => $member->id, 'checkin_at' => $today->copy()->subDays($d)->setTime(6 + ($i * 3 + $d) % 16, ($i * 7) % 60), 'source' => $d % 5 ? 'barcode' : 'manual']);
                }
            }
        }

        // Classes
        $days = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        collect(['كروس فيت', 'يوجا صباحي', 'زومبا', 'ملاكمة', 'بيلاتس', 'سبينينج', 'HIIT', 'تمارين قوة', 'إطالة', 'سباحة'])->each(fn ($name, $i) => GymClass::create([
            'name' => $name, 'trainer_id' => $trainers[$i]->id, 'room' => 'Studio '.($i % 3 + 1), 'capacity' => 12 + $i % 4 * 4,
            'weekday' => $days[$i % 7], 'start_time' => sprintf('%02d:00', 7 + $i), 'end_time' => sprintf('%02d:00', 8 + $i), 'status' => 'active',
        ]));

        // Private plans
        $ptPlans = collect(range(1, 10))->map(fn ($i) => PrivatePlan::create([
            'code' => sprintf('PT-D%03d', $i), 'name' => "باقة تدريب خاص {$i}", 'trainer_id' => $trainers[$i - 1]->id,
            'duration_days' => 30 * (1 + $i % 3), 'total_sessions' => 8 + $i % 3 * 4, 'session_duration' => 60,
            'price_per_session' => 150 + $i * 10, 'total_price' => (150 + $i * 10) * (8 + $i % 3 * 4), 'notify_before_end' => 3,
            'status' => 'active', 'description' => 'Demo PT package', 'created_by' => $owner?->id,
        ]));

        // PT sales (+ ledger entries for collected amounts)
        foreach ($members as $i => $member) {
            $plan = $ptPlans[$i];
            $total = (float) $plan->total_price;
            $paid = $i % 3 === 0 ? round($total / 2) : $total;
            $created = $today->copy()->subDays(5 + $i * 9);
            $sale = PrivatePlanSale::create([
                'member_id' => $member->id, 'plan_id' => $plan->id, 'trainer_id' => $plan->trainer_id, 'sales_user_id' => $sellers[$i % $sellers->count()]->id,
                'price' => $total, 'discount' => 0, 'total' => $total, 'paid_amount' => $paid, 'remaining_amount' => $total - $paid,
                'payment_status' => $paid >= $total ? 'paid' : 'partial', 'payment_method' => 'cash', 'status' => $i === 4 ? 'completed' : 'active',
                'start_date' => $created, 'end_date' => $created->copy()->addDays($plan->duration_days), 'invoice_number' => sprintf('PT-%s-%03d', $created->format('Ymd'), $i + 1),
            ]);
            $sale->forceFill(['created_at' => $created, 'updated_at' => $created])->save();
            Payment::create(['member_id' => $member->id, 'amount' => $paid, 'method' => 'cash', 'date' => $created->toDateString(), 'notes' => 'PT sale #'.$sale->id, 'user_id' => $sale->sales_user_id]);
        }

        // Private sessions
        foreach ($members as $i => $member) {
            PrivateSession::create([
                'member_id' => $member->id, 'trainer_id' => $ptPlans[$i]->trainer_id, 'session_date' => $today->copy()->addDays($i - 4),
                'start_time' => sprintf('%02d:00', 8 + $i), 'end_time' => sprintf('%02d:00', 9 + $i), 'duration_minutes' => 60,
                'price' => 200, 'trainer_share' => 60, 'status' => $i < 4 ? 'completed' : ($i === 4 ? 'missed' : 'scheduled'),
                'payment_status' => 'paid', 'payment_method' => 'cash', 'paid_amount' => 200, 'remaining_amount' => 0, 'final_amount' => 200,
            ]);
        }

        // Expenses
        collect([
            ['fixed', 'إيجار الصالة', 15000], ['fixed', 'رواتب الموظفين', 22000], ['operational', 'فاتورة الكهرباء', 3200], ['operational', 'فاتورة المياه', 650],
            ['marketing', 'إعلانات فيسبوك', 2500], ['equipment', 'صيانة أجهزة الكارديو', 1800], ['equipment', 'شراء أوزان حرة', 7400], ['operational', 'مستلزمات نظافة', 900],
            ['marketing', 'مطبوعات وبنرات', 1200], ['extra', 'ضيافة', 450],
        ])->each(fn ($e, $i) => Expense::create([
            'expense_date' => $today->copy()->subDays($i * 13)->toDateString(), 'category' => $e[0], 'title' => $e[1], 'amount' => $e[2],
            'method' => ['cash', 'bank', 'card'][$i % 3], 'notes' => 'Demo', 'user_id' => $owner?->id,
        ]));
    }
}
