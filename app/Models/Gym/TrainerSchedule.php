<?php

namespace App\Models\gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainerSchedule extends Model
{
    use HasFactory;

    protected $table = 'gym_trainer_schedules';

    protected $fillable = [
        'trainer_id',
        'day_of_week',
        'start_time',
        'end_time',
        'class_type',
        'max_clients',
        'status',
    ];

    public $timestamps = true;

    // 🔗 العلاقة مع المدرب
    public function trainer()
    {
        return $this->belongsTo(Trainer::class, 'trainer_id');
    }
}