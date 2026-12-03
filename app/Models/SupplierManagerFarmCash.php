<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerFarmCash extends Model
{
    protected $table = 'b0507_cash';

    protected $fillable = ['money_title', 'payer_name', 'paid_amount', 'chase_on', 'receipt_sent', 'late_fee'];

    protected $casts = ['paid_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2'];
}
