<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCryptoBalance extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'trading_asset_id', 'balance'];

    protected $casts = ['balance' => 'float'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function asset()
    {
        return $this->belongsTo(TradingAsset::class, 'trading_asset_id');
    }
}
