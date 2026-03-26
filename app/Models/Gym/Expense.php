<?php

namespace App\Models\Gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'gym_expenses';

    protected $fillable = [
        'expense_date',
        'category',
        'title',
        'amount',
        'method',
        'notes',
        'user_id',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount'       => 'decimal:2',
    ];

    public const CATEGORY_FIXED       = 'fixed';
    public const CATEGORY_OPERATIONAL = 'operational';
    public const CATEGORY_MARKETING   = 'marketing';
    public const CATEGORY_EQUIPMENT   = 'equipment';
    public const CATEGORY_EXTRA       = 'extra';

    public const METHOD_CASH   = 'cash';
    public const METHOD_CARD   = 'card';
    public const METHOD_BANK   = 'bank';
    public const METHOD_ONLINE = 'online';

    // 🔗 المستخدم الذي أدخل المصروف
    public function user()
    {
        // لو مشروعك يستخدم App\Models\User عدّل السطر التالي
        return $this->belongsTo(\App\User::class, 'user_id');
    }
}
