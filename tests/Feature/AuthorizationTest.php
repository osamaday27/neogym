<?php

namespace Tests\Feature;

use App\Http\Livewire\Gym\CreateSubscriptionSale;
use App\Http\Livewire\Gym\GymDashboard;
use App\Http\Livewire\Gym\ReportCenter;
use App\Services\Gym\SubscriptionService;
use App\Support\GymPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_requires_permission(): void
    {
        $this->actingAs($this->staff())->get('/dashbord')->assertForbidden();
        $this->actingAs($this->staff([GymPermissions::DASHBOARD]))->get('/dashbord')->assertOk();
    }

    public function test_settings_require_permission(): void
    {
        $this->actingAs($this->staff([GymPermissions::DASHBOARD]))->get('/settings')->assertForbidden();
    }

    public function test_livewire_component_rejects_user_without_module_permission(): void
    {
        $this->actingAs($this->staff([GymPermissions::ATTENDANCE]));
        Livewire::test(ReportCenter::class)->assertForbidden();
    }

    public function test_dashboard_only_offers_permitted_tabs_and_blocks_others(): void
    {
        $this->actingAs($this->staff([GymPermissions::DASHBOARD, GymPermissions::MEMBERS]));

        Livewire::test(GymDashboard::class)
            ->assertSet('activeTab', 'overview')
            ->call('changeTab', 'members')->assertSet('activeTab', 'members')
            ->call('changeTab', 'reports')
            ->assertForbidden();
    }

    public function test_owner_bypasses_permission_checks(): void
    {
        $this->actingAs($this->owner());
        Livewire::test(ReportCenter::class)->assertOk();
        Livewire::test(CreateSubscriptionSale::class)->assertOk();
    }

    public function test_invoice_idor_is_blocked(): void
    {
        $seller = $this->staff([GymPermissions::SUBSCRIPTIONS]);
        $invoice = app(SubscriptionService::class)->sell(['member_id' => $this->member()->id, 'plan_id' => $this->plan()->id], $seller->id);

        // Another salesperson (no finance permission) must not read someone else's invoice.
        $this->actingAs($this->staff([GymPermissions::SUBSCRIPTIONS]))
            ->get(route('gym.invoice.print', $invoice->id))->assertForbidden();

        // A user with no relevant permission is blocked too.
        $this->actingAs($this->staff([GymPermissions::DASHBOARD]))
            ->get(route('gym.invoice.print', $invoice->id))->assertForbidden();
    }

    public function test_invoice_visible_to_issuer_and_finance(): void
    {
        $seller = $this->staff([GymPermissions::SUBSCRIPTIONS]);
        $invoice = app(SubscriptionService::class)->sell(['member_id' => $this->member()->id, 'plan_id' => $this->plan()->id], $seller->id);

        $this->actingAs($seller)->get(route('gym.invoice.print', $invoice->id))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->actingAs($this->staff([GymPermissions::FINANCE]))->get(route('gym.invoice.print', $invoice->id))->assertOk();
    }
}
