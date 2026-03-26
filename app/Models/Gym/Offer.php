<?php

namespace App\Models\gym;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $table = 'gym_offers';

    protected $fillable = [
        'name',
        'type',
        'value',
        'start_date',
        'end_date',
        'status',
        'description'
    ];

    public function isActive()
    {
        return $this->status === 'active' &&
            now()->between($this->start_date, $this->end_date);
    }
}