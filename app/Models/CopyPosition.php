<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CopyPosition extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'expert_id',
        'invested_amount',
        'fee_amount',
        'working_amount',
        'accumulated_profit',
        'target_profit',
        'daily_roi_snapshot',
        'started_at',
        'next_trade_at',
        'expires_at',
        'stopped_at',
        'settled_at',
        'status',
        'settled_by',
        'admin_profit_adjustment',
        'admin_notes',
    ];

    protected $casts = [
        'invested_amount' => 'float',
        'fee_amount' => 'float',
        'working_amount' => 'float',
        'accumulated_profit' => 'float',
        'target_profit' => 'float',
        'daily_roi_snapshot' => 'float',
        'admin_profit_adjustment' => 'float',
        'started_at' => 'datetime',
        'next_trade_at' => 'datetime',
        'expires_at' => 'datetime',
        'stopped_at' => 'datetime',
        'settled_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function expert()
    {
        return $this->belongsTo(Expert::class);
    }

    public function simulatedTrades()
    {
        return $this->hasMany(CopySimulatedTrade::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpired($query)
    {
        return $query->where('status', 'active')->whereRaw('expires_at <= NOW()');
    }

    /**
     * Sessions that are active and due for their next simulated trade.
     */
    public function scopeDueTrade($query)
    {
        return $query->where('status', 'active')
            ->whereNotNull('next_trade_at')
              ->whereRaw('next_trade_at <= NOW()');
    }

    public function isSettleable()
    {
        return in_array($this->status, ['active', 'stopped', 'completed']);
    }

    public function totalPayout()
    {
        $working = $this->working_amount ?? $this->invested_amount;
        $profit  = $this->target_profit  ?? $this->accumulated_profit;
        return $working + $profit + $this->admin_profit_adjustment;
    }
}
