<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Bill extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'category',
        'value_to_pay',
        'expiration_date',
        'is_paid',
        'notes',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'expiration_date' => 'date:Y-m-d',
    ];

    public function valueToPay(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $value / 100,
            set: fn($value) => $value * 100,
        );
    }

    public function getStatusAttribute(): string
    {
        if ($this->is_paid) {
            return 'paid';
        }

        if ($this->expiration_date && Carbon::parse($this->expiration_date)->lt(today())) {
            return 'overdue';
        }

        return 'pending';
    }


    public function category(): Attribute
    {
        return Attribute::make(
            set: fn($value) => Str::of($value)->trim()->lower()->ascii()
        );
    }

    public function name(): Attribute
    {
        return Attribute::make(
            set: fn($value) => Str::of($value)->trim()->title()->ascii()
        );
    }

    //Scopes

    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    public function scopeExpiringSoon($query)
    {
        return $query->where('is_paid', false)
            ->whereBetween('expiration_date', [now(), now()->addDays(5)]);
    }

    public function scopeStatus($query, $status)
    {

        if ($status === 'paid') {
            return $query->where('is_paid', true);
        } elseif ($status === 'pending') {
            return $query->where('is_paid', false)
                ->whereDate('expiration_date', '>=', today());
        } elseif ($status === 'overdue') {
            return $query->where('is_paid', false)
                ->whereDate('expiration_date', '<', today());
        }

        return $query;
    }



}
