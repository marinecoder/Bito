<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiningSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'mining_plan_id',
        'invested_amount',
        'accumulated_profit',
        'daily_roi_snapshot',
        'hashrate_snapshot',
        'admin_profit_adjustment',
        'admin_notes',
        'started_at',
        'expires_at',
        'stopped_at',
        'settled_at',
        'settled_by',
        'last_profit_calculated_at',
        'status',
    ];

    protected $casts = [
        'invested_amount' => 'float',
        'accumulated_profit' => 'float',
        'daily_roi_snapshot' => 'float',
        'admin_profit_adjustment' => 'float',
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'stopped_at' => 'datetime',
        'settled_at' => 'datetime',
        'last_profit_calculated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(MiningPlan::class, 'mining_plan_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'active')->where('expires_at', '<=', now());
    }

    public function isSettleable(): bool
    {
        return in_array($this->status, ['active', 'stopped', 'completed']);
    }

    /**
     * Total amount to pay out to user on settlement.
     */
    public function totalPayout(): float
    {
        return $this->invested_amount + $this->accumulated_profit + $this->admin_profit_adjustment;
    }

    /**
     * Percentage of duration elapsed (0–100).
     */
    public function progressPercent(): int
    {
        if (!$this->started_at || !$this->expires_at) {
            return 0;
        }

        $total = $this->started_at->diffInSeconds($this->expires_at);
        if ($total <= 0) {
            return 100;
        }

        $elapsed = $this->started_at->diffInSeconds(now());

        return (int) min(100, round(($elapsed / $total) * 100));
    }

    /**
     * Days remaining until expiry.
     */
    public function daysRemaining(): int
    {
        if (!$this->expires_at || $this->expires_at->isPast()) {
            return 0;
        }

        return (int) now()->diffInDays($this->expires_at);
    }
}
