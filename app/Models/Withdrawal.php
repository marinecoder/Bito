<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    use HasFactory;

    protected $fillable = [
        'amount',
        'to_deduct',
        'payment_mode',
        'status',
        'paydetails',
        'user',
        'wallet_address',
        'bankname',
        'account_name',
        'account_number',
        'verification',
    ];

    public function duser(){
    	return $this->belongsTo(User::class , 'user');
    }
}
