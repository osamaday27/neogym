<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesTransaction extends Model
{
    use HasFactory;

    protected $table = 'gym_sales_transactions';

    protected $fillable = [
        'subscription_id',
        'member_id',
        'offer_id',
        'sales_user_id',
        'total',
        'paid_amount',
        'remaining_amount',
        'payment_status',
        'payment_method',
        'discount_value',
        'coupon_code',
        'coupon_discount',
        'invoice_number',
        'notes',
        'type',
        'printed_at'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function subscription()
    {
        return $this->belongsTo(MemberSubscription::class);
    }

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }

    public function salesperson()
    {
        return $this->belongsTo(\App\User::class, 'sales_user_id');
    }

    public function payments()
    {
        return $this->hasMany(GymPayment::class, 'transaction_id');
    }
}