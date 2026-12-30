<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expert extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'profile_picture',
        'bio',
        'area_of_expertise',
        'daily_roi',
        'profit_percentage',
        'duration_days',
        'duration_hours',
        'win_rate',
        'min_startup_capital',
        'max_capital',
        'profit_share_percentage',
        'fee_percentage',
        'early_stop_penalty',
        'trade_interval_min',
        'trade_interval_max',
        'total_profit',
        'followers_count',
        'total_roi',
        'is_active',
    ];

    protected $casts = [
        'daily_roi' => 'float',
        'profit_percentage' => 'float',
        'is_active' => 'boolean',
        'followers_count' => 'integer',
        'duration_days' => 'integer',
        'duration_hours' => 'integer',
        'min_startup_capital' => 'float',
        'max_capital' => 'float',
        'total_profit' => 'float',
        'total_roi' => 'float',
        'win_rate' => 'float',
        'profit_share_percentage' => 'float',
        'fee_percentage' => 'float',
        'early_stop_penalty' => 'float',
        'trade_interval_min' => 'integer',
        'trade_interval_max' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Returns the session duration in hours.
     * Uses duration_hours if set, otherwise converts duration_days × 24.
     */
    public function getDurationInHours(): int
    {
        if ($this->duration_hours) {
            return $this->duration_hours;
        }
        return ($this->duration_days ?? 1) * 24;
    }

    public function positions()
    {
        return $this->hasMany(CopyPosition::class);
    }

    public function activePositions()
    {
        return $this->hasMany(CopyPosition::class)->where('status', 'active');
    }

    public function getActiveFollowersCountAttribute()
    {
        return $this->activePositions()->count();
    }

    /** @deprecated Use positions() instead */
    public function copyTrades()
    {
        return $this->hasMany(CopyTrade::class);
    }

    /** @deprecated Use positions() instead */
    public function copiedUsers()
    {
        return $this->hasMany(Copy::class);
    }
}
