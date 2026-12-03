<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerFarmRecord extends Model
{
    protected $table = 'b0507_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'location_name', 'quantity_count', 'handler_name'];

    protected $casts = ['irrigated' => 'boolean'];
}
