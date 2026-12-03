<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmNotificationCrew extends Model
{
    protected $table = 'b0519_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hourly_rate', 'skill_name', 'overtime_ok', 'badge_code'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
