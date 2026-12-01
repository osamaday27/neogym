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

        // Owners bypass all checks; everyone else goes through Spatie permissions / policies.
        Gate::before(function ($user) {
            return method_exists($user, 'hasRole') && $user->hasRole(GymPermissions::SUPER_ROLE) ? true : null;
        });
    }
}
