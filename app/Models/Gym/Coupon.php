<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Coupon extends Model
{
    use HasFactory, SoftDeletes;

protected $table = 'gym_coupons';

    protected $fillable = [
        'code', 'name', 'discount_type', 'discount_value', 'min_amount',
        'usage_limit', 'usage_per_user', 'used_count', 'start_date', 'end_date',
        'status', 'allow_with_offer', 'plan_id', 'created_by',
    ];

    protected $casts = [
        'allow_with_offer' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function plan()
    {
        return $this->belongsTo(MembershipPlan::class, 'plan_id');
    }

    // ✅ تحقق صلاحية الكوبون
    public function isValid()
    {
        if ($this->status !== 'active') return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;

        $today = Carbon::today();
        if ($this->start_date && $today->lt($this->start_date)) return false;
        if ($this->end_date && $today->gt($this->end_date)) return false;

        return true;
    }
}