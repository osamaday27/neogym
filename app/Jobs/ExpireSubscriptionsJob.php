<?php

namespace App\Jobs;

use App\Services\Gym\SubscriptionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/** Nightly bulk expiration of past-due subscriptions (single set-based UPDATE). */
class ExpireSubscriptionsJob implements ShouldQueue, ShouldBeUnique
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function handle(SubscriptionService $subscriptions): void
    {
        $count = $subscriptions->expireDue();
        Log::info("IronDesk: expired {$count} subscriptions");
    }
}
