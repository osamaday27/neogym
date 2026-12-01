<?php

namespace App\Providers;

use App\Models\Gym\Offer;
use App\Models\Gym\SubscriptionPlan;
use App\Models\Gym\Trainer;
use App\Services\Gym\LookupCache;
use App\User;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Keep cached reference data in sync with writes.
        foreach ([SubscriptionPlan::class, Trainer::class, Offer::class, User::class] as $model) {
            $model::saved(fn () => LookupCache::flush());
            $model::deleted(fn () => LookupCache::flush());
        }
    }
}
