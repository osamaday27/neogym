<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrivatePlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'gym_private_plans';

    protected $fillable = [
        'code',
        'name',
        'trainer_id',
        'duration_days',
        'total_sessions',
        'session_duration',
        'price_per_session',
        'total_price',
        'notify_before_end',
        'status',
        'description',
        'created_by',
    ];

    protected $casts = [
        'duration_days' => 'integer',
        'total_sessions' => 'integer',
        'price_per_session' => 'decimal:2',
        'total_price' => 'decimal:2',
        'notify_before_end' => 'integer',
    ];

    // 🔹 توليد كود تلقائي عند الإنشاء
    protected static function booted()
    {
        static::creating(function ($plan) {
            if (empty($plan->code)) {
                $last = static::max('id') + 1;
                $plan->code = 'PP-' . str_pad($last, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    // 🔗 علاقة مع المدرب
    public function trainer()
    {
        return $this->belongsTo(Trainer::class, 'trainer_id');
    }

    // 🔗 المستخدم الذي أنشأ الخطة
    public function creator()
    {
        return $this->belongsTo(\App\User::class, 'created_by');
    }
}