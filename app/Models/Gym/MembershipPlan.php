<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MembershipPlan extends Model
{
    use HasFactory;

    protected $table = 'subscription_plans';

    protected $fillable = [
        'name','duration_days','price','description','status'
    ];

    protected $casts = [
        'name' => 'array',
        'description' => 'array',
    ];

    public function getNameTrans($locale = null): string
    {
        $locale = $locale ?: app()->getLocale();
        return $this->name;
    }

    public function getDescriptionTrans($locale = null): ?string
    {
        $locale = $locale ?: app()->getLocale();
        return $this->description[$locale] ?? null;
    }
}