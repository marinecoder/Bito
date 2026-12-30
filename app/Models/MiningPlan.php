<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiningPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'hashrate',
        'min_investment',
        'max_investment',
        'daily_roi_percentage',
        'duration_days',
        'is_active',
        'sort_order',
        'icon_color',
        'subscribers_count',
        'total_profit',
    ];

    protected $casts = [
        'min_investment' => 'float',
        'max_investment' => 'float',
        'daily_roi_percentage' => 'float',
        'duration_days' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'subscribers_count' => 'integer',
        'total_profit' => 'float',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function subscriptions()
    {
        return $this->hasMany(MiningSubscription::class);
    }

    public function activeSubscriptions()
    {
        return $this->hasMany(MiningSubscription::class)->where('status', 'active');
    }

    /**
     * Estimated monthly return for display purposes.
     */
    public function monthlyRoi(): float
    {
        return $this->daily_roi_percentage * 30;
    }
}
