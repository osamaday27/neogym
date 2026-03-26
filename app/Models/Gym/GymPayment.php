<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GymPayment extends Model
{
    use HasFactory;

    protected $table = 'gym_payments';

    protected $fillable = [
        'transaction_id',
        'amount',
        'method',
        'reference',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    // 🔗 العلاقة مع الفاتورة (SalesTransaction)
    public function transaction()
    {
        return $this->belongsTo(SalesTransaction::class, 'transaction_id');
    }

    // 🔗 علاقة غير مباشرة مع العضو
    public function member()
    {
        return $this->hasOneThrough(
            Member::class,
            SalesTransaction::class,
            'id',           // المفتاح الأساسي في SalesTransaction
            'id',           // المفتاح الأساسي في Member
            'transaction_id', // المفتاح في الجدول الحالي
            'member_id'       // المفتاح الأجنبي في SalesTransaction
        );
    }
}