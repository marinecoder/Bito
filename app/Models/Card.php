<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Card extends Model
{
    protected $fillable = [
        'user_id', 'card_type_id', 'card_holder', 'card_number',
        'expiry_month', 'expiry_year', 'cvv', 'balance', 'status',
        'shipping_address', 'tracking_number', 'issued_at', 'expires_at',
    ];

    protected $hidden = ['card_number', 'cvv'];

    protected $casts = [
        'balance'          => 'decimal:2',
        'shipping_address' => 'array',
        'issued_at'        => 'datetime',
        'expires_at'       => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cardType()
    {
        return $this->belongsTo(CardType::class);
    }

    public function transactions()
    {
        return $this->hasMany(CardTransaction::class);
    }

    // ── Scopes ────────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFrozen($query)
    {
        return $query->where('status', 'frozen');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    // ── Accessors ─────────────────────────────────────────────

    public function getMaskedNumberAttribute(): string
    {
        if (!$this->card_number) {
            return '•••• •••• •••• ••••';
        }
        $last4 = substr($this->card_number, -4);
        return '•••• •••• •••• ' . $last4;
    }

    public function getExpiryDisplayAttribute(): string
    {
        if (!$this->expiry_month || !$this->expiry_year) {
            return '--/--';
        }
        return str_pad($this->expiry_month, 2, '0', STR_PAD_LEFT) . '/' . substr($this->expiry_year, -2);
    }
}
