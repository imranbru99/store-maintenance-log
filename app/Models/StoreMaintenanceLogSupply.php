<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreMaintenanceLogSupply extends Model
{
    protected $table = 'b0036_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'next_delivery', 'min_order', 'supply_note'];

    protected $casts = ['next_delivery' => 'date'];
}
