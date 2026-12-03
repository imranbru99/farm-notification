<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmNotificationRecord extends Model
{
    protected $table = 'b0519_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'handler_name', 'window_start', 'renewal_on'];

    protected $casts = ['irrigated' => 'boolean', 'window_start' => 'datetime', 'renewal_on' => 'date'];
}
