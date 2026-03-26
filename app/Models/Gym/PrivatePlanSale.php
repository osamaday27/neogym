<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrivatePlanSale extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'gym_private_plan_sales';

    protected $fillable = [
        'member_id',
        'plan_id',
        'trainer_id',
        'sales_user_id',
        'price',
        'discount',
        'total',
        'paid_amount',
        'remaining_amount',
        'payment_status',
        'payment_method',
        'status',
        'start_date',
        'end_date',
        'auto_renew',
        'notes',
        'coupon_code',
        'coupon_discount',
        'invoice_number'
    ];

    // العلاقات
    public function member() { return $this->belongsTo(Member::class, 'member_id'); }
    public function plan() { return $this->belongsTo(PrivatePlan::class, 'plan_id'); }
    public function trainer() { return $this->belongsTo(Trainer::class, 'trainer_id'); }
    public function salesperson() { return $this->belongsTo(\App\Models\User::class, 'sales_user_id'); }
     public function payments()
    {
        return $this->hasMany(GymPayment::class, 'transaction_id');
    }
}