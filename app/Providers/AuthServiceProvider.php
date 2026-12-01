<?php

namespace App\Providers;

use App\Models\Gym\SalesTransaction;
use App\Policies\SalesTransactionPolicy;
use App\Support\GymPermissions;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        SalesTransaction::class => SalesTransactionPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();

        // Super-admins bypass every ability. Checks the Spatie role and the legacy
        // users.roles_name column so an admin is never locked out by a missing pivot row.
        Gate::before(function ($user) {
            if (method_exists($user, 'hasAnyRole') && $user->hasAnyRole(GymPermissions::SUPER_ROLES)) {
                return true;
            }

            $supers = array_map('strtolower', GymPermissions::SUPER_ROLES);

            return array_intersect(self::legacyRoles($user->roles_name ?? null), $supers) ? true : null;
        });
    }

    /** Normalises roles_name whether stored as array, JSON, or double-encoded JSON. */
    private static function legacyRoles(mixed $value): array
    {
        for ($i = 0; is_string($value) && $i < 3; $i++) {
            $decoded = json_decode($value, true);
            $value = $decoded ?? [$value];
        }

        return array_map('strtolower', array_filter((array) $value, 'is_string'));
    }
}
