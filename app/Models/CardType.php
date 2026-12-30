<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CardType extends Model
{
    protected $fillable = [
        'name', 'type', 'network', 'fee', 'delivery_days', 'description', 'is_active',
    ];

    protected $casts = [
        'fee'       => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function cards()
    {
        return $this->hasMany(Card::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
