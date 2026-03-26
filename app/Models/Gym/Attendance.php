<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    protected $fillable = [
        'member_id',
        'checkin_at',
        'source',
    ];

    protected $casts = [
        'checkin_at' => 'datetime',
    ];

    // 🔹 علاقة مع العضو
    public function member()
    {
        return $this->belongsTo(Member::class, 'member_id');
    }


protected $dates = ['checkin_at'];
}