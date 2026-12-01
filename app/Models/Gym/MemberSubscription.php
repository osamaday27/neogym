<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class MemberSubscription extends Model
{
    use HasFactory, SoftDeletes;

    // ✅ التصحيح هنا
    protected $table = 'member_subscriptions';

    protected $fillable = [
        'member_id',
        'plan_id',
        'trainer_id',
        'start_date',
        'end_date',
        'remaining_sessions',
        'price',
        'discount',
        'total',
        'paid_amount',
        'remaining_amount',
        'payment_status',
        'payment_method',
        'status',
        'auto_renew',
        'notification_sent',
        'notes',
        'frozen_at',
        'user_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'frozen_at' => 'date',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'auto_renew' => 'boolean',
        'notification_sent' => 'boolean',
    ];

    // ============================
    // 🔗 العلاقات (Relations)
    // ============================

    /** العضو المرتبط بالاشتراك */
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    /** خطة الاشتراك */
public function plan()
{
    return $this->belongsTo(\App\Models\Gym\SubscriptionPlan::class, 'plan_id');
}


    /** المدرب (في حال كانت خطة خاصة) */
    public function trainer()
    {
        return $this->belongsTo(Trainer::class, 'trainer_id');
    }

    /** الجلسات الخاصة المرتبطة بهذا الاشتراك */
    public function privateSessions()
    {
        return $this->hasMany(PrivateSession::class, 'subscription_id');
    }

    // ============================
    // ⚙️ الدوال الذكية (Accessors & Helpers)
    // ============================

    /** Used PT sessions. Uses withCount('usedSessions') when eager-loaded to avoid N+1. */
    public function usedSessions()
    {
        return $this->privateSessions()->whereIn('status', ['completed', 'missed']);
    }

    public function getUsedSessionsAttribute()
    {
        return $this->attributes['used_sessions_count'] ?? $this->usedSessions()->count();
    }

    /** Remaining sessions: stored column wins; otherwise derived from plan minus used. */
    public function getRemainingSessionsAttribute($value)
    {
        if ($value !== null) {
            return (int) $value;
        }

        return max((int) ($this->plan->total_sessions ?? 0) - $this->used_sessions, 0);
    }

    /** هل الاشتراك ساري الآن؟ */
    public function getIsActiveAttribute()
    {
        return $this->status === 'active' && $this->end_date->endOfDay()->isFuture();
    }

    /** التحقق من الانتهاء */
    public function getIsExpiredAttribute()
    {
        return $this->end_date->isPast() || $this->status === 'expired';
    }

    /** التحقق من وجوب إرسال تنبيه قبل الانتهاء */
    public function shouldNotifyBeforeEnd($daysBefore = 3)
    {
        return !$this->notification_sent &&
            $this->end_date->isBetween(
                now(),
                now()->addDays($daysBefore)
            );
    }

    // ============================
    // 💰 الدوال المالية (Financial Logic)
    // ============================

    /** حساب المبلغ المتبقي */
    public function calculateRemainingAmount()
    {
        $remaining = $this->total - $this->paid_amount;
        $this->remaining_amount = max($remaining, 0);

        if ($this->remaining_amount == 0) {
            $this->payment_status = 'paid';
        } elseif ($this->paid_amount > 0) {
            $this->payment_status = 'partial';
        } else {
            $this->payment_status = 'unpaid';
        }

        $this->save();
    }

    /** تجديد الاشتراك */
    public function renew()
    {
        if (!$this->auto_renew || $this->status !== 'expired') {
            return false;
        }

        $this->update([
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addDays($this->plan->duration_days),
            'status' => 'active',
            'notification_sent' => false,
            'remaining_sessions' => $this->plan->total_sessions ?? 0,
        ]);

        return true;
    }

    /** إلغاء الاشتراك */
    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'paused',
            'notes' => $this->notes . "\n⛔ تم الإيقاف: {$reason}",
        ]);
    }

    protected $dates = ['start_date', 'end_date'];
}