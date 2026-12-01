<?php

namespace Tests\Feature;

use App\Http\Livewire\Gym;
use App\Support\GymPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** Renders every module + page as the owner to catch runtime errors (missing columns, relations, views). */
class ModuleSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function componentProvider(): array
    {
        return array_map(fn ($c) => [$c], [
            Gym\GymDashboard::class, Gym\QuickCheckIn::class, Gym\MemberManagement::class, Gym\SalesManagement::class,
            Gym\SubscriptionPlanManagement::class, Gym\PrivatePlanManagement::class, Gym\ClassesManagement::class,
            Gym\TrainerManagement::class, Gym\AttendanceManagement::class, Gym\OffersManagement::class, Gym\Coupons::class,
            Gym\PaymentManagement::class, Gym\ExpensesManagement::class, Gym\ReportCenter::class,
            Gym\CreateSubscriptionSale::class, Gym\CreatePrivatePlanSale::class, Gym\ManagePrivatePlanSales::class,
            Gym\ClassCreate::class,
        ]);
    }

    /** @dataProvider componentProvider */
    public function test_component_renders_with_data(string $component): void
    {
        $this->actingAs($this->owner());
        $member = $this->member();
        $this->activeSubscription($member);

        Livewire::test($component)->assertOk();
    }

    public function test_every_dashboard_tab_switches_cleanly(): void
    {
        $this->actingAs($this->owner());
        $this->activeSubscription($this->member());

        $dash = Livewire::test(Gym\GymDashboard::class);
        foreach (array_keys(GymPermissions::TABS) as $tab) {
            $dash->call('changeTab', $tab)->assertOk()->assertSet('activeTab', $tab);
        }
    }

    public function test_pages_render(): void
    {
        $this->actingAs($this->owner());

        foreach (['/dashbord', '/dashbord?tab=members', '/classes', '/classes/create', '/settings', '/countries', '/currencies', '/nationalities_settings', '/places_settings'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }
}
