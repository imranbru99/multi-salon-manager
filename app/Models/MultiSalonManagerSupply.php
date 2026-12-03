<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiSalonManagerSupply extends Model
{
    protected $table = 'b0693_supply';

    protected $fillable = ['item_name', 'last_cost', 'lead_days', 'contact_name', 'min_order', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
