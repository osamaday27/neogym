<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'member_id',
        'amount',
        'method',
        'date',
        'notes',
        'user_id',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    // 🔗 العلاقة مع العضو
    public function member()
    {
        return $this->belongsTo(\App\Models\Gym\Member::class, 'member_id');
    }

    // 🔗 العلاقة مع المستخدم (القائم بالدفع)
    public function user()
    {
        return $this->belongsTo(\App\User::class, 'user_id');
    }
}