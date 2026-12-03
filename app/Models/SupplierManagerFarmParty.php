<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerFarmParty extends Model
{
    protected $table = 'b0507_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'quantity_count', 'approved_flag', 'source_name'];

    protected $casts = ['credit_ok' => 'boolean', 'approved_flag' => 'boolean'];
}
