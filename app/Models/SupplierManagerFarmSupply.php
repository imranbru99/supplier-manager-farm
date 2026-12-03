<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerFarmSupply extends Model
{
    protected $table = 'b0507_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'pack_qty', 'next_delivery', 'min_order', 'warehouse_name'];

    protected $casts = ['next_delivery' => 'date'];
}
