<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiSalonManagerParty extends Model
{
    protected $table = 'b0693_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'due_on', 'priority_band', 'window_start'];

    protected $casts = ['opened_on' => 'date', 'due_on' => 'date', 'window_start' => 'datetime'];
}
