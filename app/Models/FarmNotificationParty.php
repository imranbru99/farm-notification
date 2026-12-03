<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmNotificationParty extends Model
{
    protected $table = 'b0519_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'balance_due', 'external_ref', 'source_name'];

    protected $casts = ['credit_ok' => 'boolean', 'balance_due' => 'decimal:2'];
}
