<?php

namespace App\Notifications;

use App\Models\Gym\MemberSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionExpiringSoon extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public MemberSubscription $subscription)
    {
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(config('app.name').' — Your membership is ending soon')
            ->greeting('Hi '.($this->subscription->member->first_name ?? ''))
            ->line('Your '.($this->subscription->plan->name ?? 'membership').' plan ends on '.$this->subscription->end_date->toDateString().'.')
            ->line('Renew at the front desk to keep training without interruption.');
    }
}
