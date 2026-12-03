<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmNotificationDiary extends Model
{
    protected $table = 'b0519_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'severity', 'witness_name', 'public_flag'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
