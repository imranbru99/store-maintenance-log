<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreMaintenanceLogRecord extends Model
{
    protected $table = 'b0036_record';

    protected $fillable = ['asset_code', 'fault_title', 'reported_on', 'repair_cost', 'counter_name', 'channel_name'];

    protected $casts = ['reported_on' => 'date', 'repair_cost' => 'decimal:2'];
}
