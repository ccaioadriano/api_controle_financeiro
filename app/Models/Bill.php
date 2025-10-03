<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'name',
        'value_to_pay',
        'expiration_date',
        'is_paid',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'expiration_date' => 'date',
    ];

    public function valueToPay(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value / 100,
            set: fn ($value) => $value * 100,
        );
    }
}
