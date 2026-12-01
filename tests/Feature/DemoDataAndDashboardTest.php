<?php

namespace Tests\Feature;

use App\Http\Livewire\Gym\OverviewDashboard;
use App\Http\Livewire\Gym\ReportCenter;
use App\Models\Gym;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DemoDataAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_creates_ten_records_per_module_and_is_idempotent(): void
    {
        $this->owner();
        $this->seed(DemoDataSeeder::class);
        $this->seed(DemoDataSeeder::class);

        foreach ([Gym\Member::class, Gym\SubscriptionPlan::class, Gym\Trainer::class, Gym\Offer::class, Gym\Coupon::class,
            Gym\MemberSubscription::class, Gym\SalesTransaction::class, Gym\GymClass::class, Gym\PrivatePlan::class,
            Gym\PrivatePlanSale::class, Gym\PrivateSession::class, Gym\Expense::class] as $model) {
            $this->assertSame(10, $model::count(), $model);
        }
        $this->assertGreaterThanOrEqual(10, Gym\Attendance::count());
        $this->assertGreaterThan(0, Gym\Payment::sum('amount'));
    }

    public function test_dashboard_and_reports_render_with_demo_data(): void
    {
        $this->actingAs($this->owner());
        $this->seed(DemoDataSeeder::class);

        Livewire::test(OverviewDashboard::class)->assertOk()->assertSee('DEMO', false);
        $reports = Livewire::test(ReportCenter::class)->assertOk();
        foreach (['today', 'week', 'quarter', 'year'] as $period) {
            $reports->call('setPeriod', $period)->assertOk();
        }
        $reports->call('export', 'revenue')->assertOk();

        $this->get('/dashbord')->assertOk()->assertSee('id-sidebar', false)->assertSee('IronDesk');
    }

    public function test_login_page_shows_new_brand(): void
    {
        $this->get('/login')->assertOk()->assertSee('irondesk-logo.svg', false);
    }
}
