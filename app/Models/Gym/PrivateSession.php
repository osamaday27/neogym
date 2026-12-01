<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class PrivateSession extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'private_sessions';

    protected $fillable = [
        'member_id',
        'trainer_id',
        'subscription_id',
        'session_date',
        'start_time',
        'end_time',
        'duration_minutes',
        'price',
        'trainer_share',
        'status',
        'notes',
        'payment_status',
        'payment_method',
        'paid_amount',
        'remaining_amount',
        'penalty_amount',
        'penalty_reason',
        'final_amount',
        'trainer_paid',
    ];

    protected $casts = [
        'session_date' => 'date',
        'trainer_paid' => 'boolean',
    ];

    // ============================
    // 🔗 العلاقات (Relations)
    // ============================

    /** العضو المرتبط بالجلسة */
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    /** المدرب المرتبط بالجلسة */
    public function trainer()
    {
        return $this->belongsTo(Trainer::class, 'trainer_id');
    }

    /** الاشتراك الذي تنتمي إليه الجلسة */
    public function subscription()
    {
        return $this->belongsTo(MemberSubscription::class, 'subscription_id');
    }

    // ============================
    // ⚙️ Accessors & Helpers
    // ============================

    /** مدة الجلسة تلقائيًا */
    public function getDurationMinutesAttribute($value)
    {
        if ($value) return $value;

        if ($this->start_time && $this->end_time) {
            return Carbon::parse($this->start_time)->diffInMinutes(Carbon::parse($this->end_time));
        }

        return null;
    }

    /** نصيب المدرب المحسوب تلقائيًا */
    public function getTrainerShareAmountAttribute()
    {
        if ($this->trainer_share) {
            return ($this->price * $this->trainer_share) / 100;
        }
        return 0;
    }

    /** المبلغ النهائي بعد الخصم أو الغرامة */
    public function getFinalAmountAttribute($value)
    {
        $base = $this->price ?? 0;
        $penalty = $this->penalty_amount ?? 0;
        return $value ?: max($base - $penalty, 0);
    }

    /** هل الجلسة مدفوعة بالكامل؟ */
    public function getIsPaidAttribute()
    {
        return $this->payment_status === 'paid';
    }

    /** هل الجلسة اكتملت؟ */
    public function getIsCompletedAttribute()
    {
        return $this->status === 'completed';
    }

    /** هل الجلسة تم إلغاؤها؟ */
    public function getIsCanceledAttribute()
    {
        return $this->status === 'canceled';
    }

    // ============================
    // 🧠 منطق الأعمال (Business Logic)
    // ============================

    /** حساب حالة الدفع تلقائيًا */
    public function calculatePaymentStatus()
    {
        $remaining = $this->price - $this->paid_amount;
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

    /** تسجيل غرامة */
    public function applyPenalty($amount, $reason = null)
    {
        $this->update([
            'penalty_amount' => $amount,
            'penalty_reason' => $reason,
            'final_amount' => max(($this->price ?? 0) - $amount, 0),
        ]);
    }

    /** إنهاء الجلسة */
    public function completeSession()
    {
        $this->update([
            'status' => 'completed',
        ]);

        // خصم الجلسة من اشتراك العضو لو مرتبط
        if ($this->subscription) {
            $remaining = max($this->subscription->remaining_sessions - 1, 0);
            $this->subscription->update(['remaining_sessions' => $remaining]);
        }
    }

    /** إلغاء الجلسة */
    public function cancelSession($reason = null, $withPenalty = false)
    {
        $data = [
            'status' => 'canceled',
            'notes' => $this->notes . __('
⛔ تم الإلغاء: ') . ($reason ?? __('بدون سبب محدد')),
        ];

        if ($withPenalty) {
            $data['penalty_amount'] = $this->price * 0.25; // خصم 25% كمثال
            $data['penalty_reason'] = __('إلغاء متأخر');
        }

        $this->update($data);
    }

    /** التحقق من التعارض مع جلسة أخرى */
    public static function hasConflict($trainer_id, $member_id, $date, $start_time, $end_time)
    {
        return self::whereDate('session_date', $date)
            ->where(function ($q) use ($trainer_id, $member_id) {
                $q->where('trainer_id', $trainer_id)
                  ->orWhere('member_id', $member_id);
            })
            ->where(function ($q) use ($start_time, $end_time) {
                $q->whereBetween('start_time', [$start_time, $end_time])
                  ->orWhereBetween('end_time', [$start_time, $end_time]);
            })
            ->where('status', '!=', 'canceled')
            ->exists();
    }

    /** تحديث نصيب المدرب بعد الدفع */
    public function markTrainerPaid()
    {
        $this->update(['trainer_paid' => true]);
    }
}