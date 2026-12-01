<?php

namespace Database\Seeders;

use App\Support\GymPermissions;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Creates (or updates) the IronDesk owner account.
     * Credentials come from ADMIN_EMAIL / ADMIN_PASSWORD; when no password is set a
     * random one is generated and printed once — no credentials live in source control.
     */
    public function run()
    {
        $email = env('ADMIN_EMAIL', 'admin@irondesk.local');
        $password = env('ADMIN_PASSWORD') ?: Str::random(16);

        $user = User::firstOrNew(['email' => $email]);
        if (! $user->exists) {
            $user->fill([
                'name' => env('ADMIN_NAME', 'IronDesk Owner'),
                'password' => Hash::make($password),
                'roles_name' => [GymPermissions::SUPER_ROLE],
                'Status' => 'Enabled',
            ])->save();
            $user->forceFill(['email_verified_at' => now()])->save();

            if (! env('ADMIN_PASSWORD')) {
                $this->command?->warn("Owner account {$email} created with generated password: {$password}");
            }
        }

        $role = Role::firstOrCreate(['name' => GymPermissions::SUPER_ROLE, 'guard_name' => 'web']);
        $role->syncPermissions(Permission::where('guard_name', 'web')->pluck('id')->all());
        $user->assignRole($role);
    }
}
