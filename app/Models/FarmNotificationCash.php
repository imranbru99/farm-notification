<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmNotificationCash extends Model
{
    protected $table = 'b0519_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'tax_amount', 'paid_amount', 'receipt_sent'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
