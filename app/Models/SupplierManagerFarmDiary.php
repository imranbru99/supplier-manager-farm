<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierManagerFarmDiary extends Model
{
    protected $table = 'b0507_diary';

    protected $fillable = ['entry_title', 'happened_at', 'location_name', 'follow_up_on', 'witness_name', 'next_step'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
