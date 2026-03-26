<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GymClass extends Model
{
    use HasFactory;

    protected $table = 'gym_classes';

    protected $fillable = [
        'name',
        'trainer_id',
        'room',
        'capacity',
        'weekday',
        'start_time',
        'end_time',
        'status',
        'notes',
    ];

    protected $casts = [
      'start_time' => 'string',
        'end_time'   => 'string',
    ];

    // 🔹 العلاقة مع المدرب
    public function trainer()
    {
        return $this->belongsTo(Trainer::class, 'trainer_id');
    }

    // 🔹 العلاقة مع الحضور
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'class_id');
    }
}