<?php

namespace Database\Seeders;

use App\Support\GymPermissions as P;
use App\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Idempotent RBAC sync: creates every permission the code references, the owner
 * role plus sensible staff roles, and guarantees at least one owner exists.
 * Safe to re-run at any time.
 */
class RolesAndPermissionsSeeder extends Seeder
{
    public const ROLES = [
        'receptionist' => [P::DASHBOARD, P::ATTENDANCE, P::MEMBERS, P::SUBSCRIPTIONS],
        'trainer' => [P::DASHBOARD, P::ATTENDANCE, P::TRAINERS],
        'accountant' => [P::DASHBOARD, P::FINANCE, P::REPORTS],
    ];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (P::all() as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $owner = Role::firstOrCreate(['name' => P::SUPER_ROLE, 'guard_name' => 'web']);
        $owner->syncPermissions(Permission::where('guard_name', 'web')->get());

        foreach (self::ROLES as $role => $permissions) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web'])->givePermissionTo($permissions);
        }

        $this->ensureOwner($owner);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    /** Promote legacy super-admins (users.roles_name) — or, if none, the first user — to owner. */
    private function ensureOwner(Role $owner): void
    {
        if (User::whereHas('roles', fn ($q) => $q->whereIn('name', P::SUPER_ROLES))->exists()) {
            return;
        }

        $supers = array_map('strtolower', P::SUPER_ROLES);
        $candidates = User::orderBy('id')->get()->filter(
            fn (User $u) => array_intersect(array_map('strtolower', (array) ($u->roles_name ?? [])), $supers)
        );

        if ($candidates->isEmpty() && $first = User::orderBy('id')->first()) {
            $candidates = collect([$first]);
        }

        foreach ($candidates as $user) {
            $user->assignRole($owner);
            $user->forceFill([
                'roles_name' => [P::SUPER_ROLE],
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
            $this->command?->info("Granted '{$owner->name}' role to {$user->email}");
        }
    }
}
