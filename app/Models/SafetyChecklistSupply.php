<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyChecklistSupply extends Model
{
    protected $table = 'b0180_supply';

    protected $fillable = ['item_name', 'sku_code', 'next_delivery', 'min_order', 'warehouse_name', 'tax_number'];

    protected $casts = ['next_delivery' => 'date'];
}
