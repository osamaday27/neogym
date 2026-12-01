<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trainer extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'gym_trainers';

    protected $fillable = [
        'code',
        'first_name',
        'last_name',
        'gender',
        'birthdate',
        'phone',
        'email',
        'specialization',
        'certifications',
        'experience_years',
        'bio',
        'salary',
        'commission_rate',
        'status',
        'branch_id',
        'photo',
        'user_id',
    ];

    protected $casts = [
        'certifications' => 'array',
        'birthdate' => 'date',
    ];

    // 🎯 إنشاء كود تلقائي
    protected static function booted()
    {
        static::creating(function ($trainer) {
            if (empty($trainer->code)) {
                $last = static::max('id') + 1;
                $trainer->code = 'TR-' . str_pad($last, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    // 🔗 العلاقات
    public function schedules()
    {
        return $this->hasMany(TrainerSchedule::class, 'trainer_id');
    }

    public function commissions()
    {
        return $this->hasMany(TrainerCommission::class, 'trainer_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\User::class, 'user_id');
    }

    /** Display name used by dropdowns / invoices (table has first_name + last_name only). */
    public function getNameAttribute(): string
    {
        return trim(($this->first_name ?? '').' '.($this->last_name ?? ''));
    }
}
