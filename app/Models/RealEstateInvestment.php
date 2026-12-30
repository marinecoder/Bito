<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RealEstateInvestment extends Model
{
    protected $table = 'real_estate_investments';

    protected $fillable = [
        'user_id',
        'property_id',
        'amount',
        'tokens',
        'profit_earned',
        'status',
        'activated_at',
        'expire_date',
        'last_growth',
    ];

    protected $casts = [
        'amount'       => 'float',
        'profit_earned'=> 'float',
        'tokens'       => 'integer',
        'activated_at' => 'datetime',
        'expire_date'  => 'datetime',
        'last_growth'  => 'datetime',
    ];

    public function property()
    {
        return $this->belongsTo(RealEstateProperty::class, 'property_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
