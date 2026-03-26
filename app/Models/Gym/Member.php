<?php

namespace App\Models\gym;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class member extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'members';

    protected $fillable = ['code', 'first_name', 'last_name', 'gender', 'birthdate', 'national_id', 'photo', 'phone', 'phone_alt', 'email', 'address', 'city', 'country', 'emergency_contact_name', 'emergency_contact_relation', 'emergency_contact_phone', 'join_date', 'membership_type', 'card_number', 'status', 'branch_id', 'user_id', 'weight', 'height', 'blood_type', 'medical_conditions', 'allergies', 'fitness_goals', 'last_subscription_date', 'registration_source', 'referral_code', 'updated_by'];

    protected $casts = [
        'birthdate' => 'date',
        'join_date' => 'date',
        'last_subscription_date' => 'date',
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
    ];

   protected static function booted()
{
    static::creating(function ($model) {
        if (empty($model->code)) {
            // ✅ توليد رقم عشوائي مكون من 10 أرقام فقط
            $model->code = str_pad(mt_rand(0, 9999999999), 10, '0', STR_PAD_LEFT);
        }

        if (empty($model->status)) {
            $model->status = 'active';
        }
    });
}


    // Accessors
    public function getFullNameAttribute(): string
    {
        return trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
    }

    // علاقات اختيارية
    public function branch()
    {
        return $this->belongsTo(\App\Models\gym\branch::class, 'branch_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function updater()
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }
    public function privateSessions()
    {
        return $this->hasMany(\App\Models\gym\PrivateSession::class, 'member_id');
    }
   public function subscriptions()
{
    return $this->hasMany(\App\Models\gym\MemberSubscription::class, 'member_id');
}

    public function attendances()
{
    return $this->hasMany(Attendance::class);
}


}