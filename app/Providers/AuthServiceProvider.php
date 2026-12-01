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
        // users.roles_name JSON column so an admin is never locked out by a missing pivot row.
        Gate::before(function ($user) {
            if (method_exists($user, 'hasAnyRole') && $user->hasAnyRole(GymPermissions::SUPER_ROLES)) {
                return true;
            }

            $legacy = array_map('strtolower', (array) ($user->roles_name ?? []));

            return array_intersect($legacy, array_map('strtolower', GymPermissions::SUPER_ROLES)) ? true : null;
        });
    }
}
