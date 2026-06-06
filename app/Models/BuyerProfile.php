<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuyerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'preferred_location',
        'budget_min',
        'budget_max',
        'property_type',
        'bedrooms_min',
        'bathrooms_min',
        'additional_requirements',
        'is_pre_approved',
    ];

    protected $casts = [
        'budget_min' => 'decimal:2',
        'budget_max' => 'decimal:2',
        'is_pre_approved' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getBudgetRangeAttribute(): string
    {
        $min = $this->budget_min ? '$' . number_format($this->budget_min) : 'Any';
        $max = $this->budget_max ? '$' . number_format($this->budget_max) : 'Any';
        return "{$min} - {$max}";
    }
}