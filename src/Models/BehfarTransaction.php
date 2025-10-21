<?php

namespace IAliReza\BehfarPayment\Models;

use Illuminate\Database\Eloquent\Model;

class BehfarTransaction extends Model
{
    protected $table = 'behfar_transactions';

    protected $fillable = [
        'bipg_payment_id',
        'terminal_id',
        'amount',
        'original_amount',
        'paid_amount',
        'status',
        'resp_code',
        'description',
    ];

    protected $casts = [
        'amount' => 'integer',
        'original_amount' => 'integer',
        'paid_amount' => 'integer',
        'resp_code' => 'integer',
    ];
}
