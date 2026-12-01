<?php

namespace Tests\Feature;

use App\Http\Livewire\Gym\ReportCenter;
use App\Models\Gym\SalesTransaction;
use App\Services\Gym\SubscriptionService;
use App\Support\GymPermissions as P;
use App\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class RbacSyncTest extends TestCase
{
    use RefreshDatabase;

    private function bareUser(array $attrs = []): User
    {
        return User::forceCreate(array_merge([
            'name' => 'U', 'email' => uniqid().'@t.test', 'password' => Hash::make('x'),
            'Status' => 'Enabled', 'roles_name' => json_encode([]), 'email_verified_at' => now(),
        ], $attrs));
    }

    public function test_seeder_creates_every_referenced_permission_and_is_idempotent(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->seed(RolesAndPermissionsSeeder::class);

        foreach (P::all() as $name) {
            $this->assertSame(1, Permission::where('name', $name)->count(), $name);
        }
        foreach (array_unique(array_values(P::TABS)) as $name) {
            $this->assertContains($name, P::all());
        }
    }

    public function test_seeder_promotes_first_user_when_no_owner_exists(): void
    {
        $admin = $this->bareUser(['email_verified_at' => null]);
        $this->seed(RolesAndPermissionsSeeder::class);

        $admin->refresh();
        $this->assertTrue($admin->hasRole(P::SUPER_ROLE));
        $this->assertNotNull($admin->email_verified_at);
        $this->actingAs($admin)->get('/dashbord')->assertOk();
    }

    public function test_legacy_roles_name_admin_bypasses_gates_without_spatie_pivot(): void
    {
        $legacy = $this->bareUser(['roles_name' => json_encode(['admin'])]);

        foreach (['/dashbord', '/settings', '/classes'] as $uri) {
            $this->actingAs($legacy)->get($uri)->assertOk();
        }
    }

    /** @return array<string, array{0:string, 1:array<string,int>}> */
    public function roleMatrix(): array
    {
        return [
            'receptionist' => ['receptionist', ['/dashbord' => 200, '/settings' => 403, '/classes' => 403]],
            'trainer' => ['trainer', ['/dashbord' => 200, '/settings' => 403, '/classes' => 200]],
            'accountant' => ['accountant', ['/dashbord' => 200, '/settings' => 403, '/classes' => 403]],
            'owner' => ['owner', ['/dashbord' => 200, '/settings' => 200, '/classes' => 200]],
        ];
    }

    /** @dataProvider roleMatrix */
    public function test_role_route_matrix(string $role, array $expected): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = $this->bareUser();
        $user->assignRole($role);

        foreach ($expected as $uri => $status) {
            $this->actingAs($user)->get($uri)->assertStatus($status);
        }
    }

    public function test_user_without_role_is_still_forbidden(): void
    {
        $this->seed(RolesAndPermissionsSeeder::class);
        $user = $this->bareUser();

        $this->actingAs($user)->get('/dashbord')->assertForbidden();
        $this->actingAs($user);
        Livewire::test(ReportCenter::class)->assertForbidden();
    }

    public function test_seller_can_print_legacy_invoice_without_salesperson(): void
    {
        $seller = $this->staff([P::SUBSCRIPTIONS]);
        $invoice = app(SubscriptionService::class)->sell(['member_id' => $this->member()->id, 'plan_id' => $this->plan()->id], $seller->id);
        SalesTransaction::whereKey($invoice->id)->update(['sales_user_id' => null]);

        $this->actingAs($this->staff([P::SUBSCRIPTIONS]))->get(route('gym.invoice.print', $invoice->id))->assertOk();
    }
}
