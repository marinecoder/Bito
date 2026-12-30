<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GasFeeRequest extends Model
{
    use HasFactory;

    const STATUS_PENDING_DEPOSIT     = 'pending_deposit';
    const STATUS_AWAITING_APPROVAL   = 'awaiting_approval';
    const STATUS_PAID                = 'paid';
    const STATUS_USED                = 'used';

    protected $fillable = [
        'user_id',
        'swap_from',
        'swap_to',
        'swap_amount',
        'gas_fee_pct',
        'gas_fee_amount',
        'deposit_id',
        'status',
    ];

    protected $casts = [
        'swap_amount'    => 'float',
        'gas_fee_pct'    => 'float',
        'gas_fee_amount' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function deposit()
    {
        return $this->belongsTo(Deposit::class);
    }
}
