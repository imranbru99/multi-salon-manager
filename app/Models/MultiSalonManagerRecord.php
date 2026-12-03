<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiSalonManagerRecord extends Model
{
    protected $table = 'b0693_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'owner_name', 'due_on', 'external_ref'];

    protected $casts = ['retail_added' => 'boolean', 'due_on' => 'date'];
}
