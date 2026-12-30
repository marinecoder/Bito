<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateProperty extends Model
{
    protected $table = 'real_estate_properties';

    protected $fillable = [
        'name',
        'location',
        'description',
        'image',
        'images',
        'features',
        'property_value',
        'roi_percentage',
        'total_tokens',
        'tokens_sold',
        'token_price',
        'min_investment',
        'max_investment',
        'increment_interval',
        'increment_type',
        'increment_amount',
        'expiration_days',
        'tag',
        'status',
    ];

    protected $casts = [
        'images'           => 'array',
        'features'         => 'array',
        'roi_percentage'   => 'float',
        'token_price'      => 'float',
        'min_investment'   => 'float',
        'max_investment'   => 'float',
        'increment_amount' => 'float',
        'total_tokens'     => 'integer',
        'tokens_sold'      => 'integer',
        'expiration_days'  => 'integer',
    ];

    public function investments()
    {
        return $this->hasMany(RealEstateInvestment::class, 'property_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /** Tokens still available for purchase */
    public function getAvailableTokensAttribute(): int
    {
        return max(0, $this->total_tokens - $this->tokens_sold);
    }

    /** Tag CSS colour class */
    public function getTagClassAttribute(): string
    {
        return match ($this->tag) {
            'HOT'  => 'bg-red-500/80 text-white',
            'NEW'  => 'bg-emerald-500/80 text-black',
            'TOP'  => 'bg-yellow-400/80 text-black',
            default => '',
        };
    }
}
