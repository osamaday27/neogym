<?php

namespace App\Jobs;

use App\Models\Gym\MemberSubscription;
use App\Notifications\SubscriptionExpiringSoon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

/** Emails members whose subscription ends within $days. Streams rows with chunkById. */
class SendExpiryRemindersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $days = 3)
    {
    }

    public function handle(): void
    {
        MemberSubscription::with(['member:id,first_name,last_name,email', 'plan:id,name'])
            ->where('status', 'active')
            ->where('notification_sent', false)
            ->whereBetween('end_date', [today(), today()->addDays($this->days)])
            ->chunkById(200, function ($subscriptions) {
                foreach ($subscriptions as $subscription) {
                    if ($subscription->member?->email) {
                        Notification::route('mail', $subscription->member->email)
                            ->notify(new SubscriptionExpiringSoon($subscription));
                    }
                }
                MemberSubscription::whereKey($subscriptions->modelKeys())->update(['notification_sent' => true]);
            });
    }
}
