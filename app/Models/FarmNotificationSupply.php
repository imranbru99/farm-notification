<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmNotificationSupply extends Model
{
    protected $table = 'b0519_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'preferred', 'quality_ok', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
