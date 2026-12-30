<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CardTransaction extends Model
{
    protected $fillable = [
        'card_id', 'user_id', 'type', 'amount', 'description', 'status', 'reference',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function card()
    {
        return $this->belongsTo(Card::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
