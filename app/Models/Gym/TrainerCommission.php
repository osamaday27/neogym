<?php

namespace App\Models\gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainerCommission extends Model
{
    use HasFactory;

    protected $table = 'gym_trainer_commissions';

    protected $fillable = [
        'trainer_id',
        'month',
        'total_sessions',
        'total_clients',
        'total_income',
        'commission_value',
        'notes',
        'approved_by',
    ];

    public $timestamps = true;

    // 🔗 العلاقة مع المدرب
    public function trainer()
    {
        return $this->belongsTo(Trainer::class, 'trainer_id');
    }

    // 🔗 العلاقة مع المستخدم الذي اعتمد العمولة
    public function approver()
    {
        return $this->belongsTo(\App\Models\User::class, 'approved_by');
    }
}