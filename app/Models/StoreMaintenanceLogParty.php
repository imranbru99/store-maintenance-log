<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreMaintenanceLogParty extends Model
{
    protected $table = 'b0036_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'preferred_aisle', 'since_on', 'condition_note'];

    protected $casts = ['since_on' => 'date'];
}
