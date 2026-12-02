<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreMaintenanceLogDiary extends Model
{
    protected $table = 'b0036_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'follow_up_on', 'witness_name', 'diary_note'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
