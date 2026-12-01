<?php

namespace App\Services\Gym;

use App\Models\Gym\Offer;
use App\Models\Gym\SubscriptionPlan;
use App\Models\Gym\Trainer;
use App\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Cached read models for rarely-changing reference data used by sale / booking
 * dropdowns. Invalidated by model events registered in AppServiceProvider.
 */
class LookupCache
{
    public const TTL = 3600;

    public const KEYS = ['irondesk.plans', 'irondesk.trainers', 'irondesk.offers', 'irondesk.staff'];

    public static function activePlans(): Collection
    {
        return Cache::remember('irondesk.plans', self::TTL, fn () => SubscriptionPlan::where('status', 'active')->orderBy('name')->get());
    }

    public static function activeTrainers(): Collection
    {
        return Cache::remember('irondesk.trainers', self::TTL, fn () => Trainer::where('status', 'active')->orderBy('first_name')->get());
    }

    public static function activeOffers(): Collection
    {
        return Cache::remember('irondesk.offers', self::TTL, fn () => Offer::where('status', 'active')->orderBy('name')->get());
    }

    public static function staff(): Collection
    {
        return Cache::remember('irondesk.staff', self::TTL, fn () => User::select('id', 'name')->orderBy('name')->get());
    }

    public static function flush(): void
    {
        foreach (self::KEYS as $key) {
            Cache::forget($key);
        }
    }
}
