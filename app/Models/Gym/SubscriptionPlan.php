<?php

namespace App\Models\gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $table = 'subscription_plans';

    protected $fillable = [
        'name',
        'duration_days',
        'sessions_per_week',
        'total_sessions',
        'guest_sessions',
        'guest_days',
        'price',
        'notify_before_end',
        'status',
        'description'
    ];

    protected $casts = [
        'guest_days' => 'array',
    ];
    public function getNameTrans($locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        return $this->name;
    }
    
}