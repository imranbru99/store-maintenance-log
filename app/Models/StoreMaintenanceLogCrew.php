<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreMaintenanceLogCrew extends Model
{
    protected $table = 'b0036_crew';

    protected $fillable = ['crew_name', 'role_title', 'review_on', 'overtime_ok', 'badge_code', 'language_name'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
