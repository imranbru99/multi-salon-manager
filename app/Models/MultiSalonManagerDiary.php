<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiSalonManagerDiary extends Model
{
    protected $table = 'b0693_diary';

    protected $fillable = ['location_name', 'closed_flag', 'minutes_spent', 'public_flag', 'diary_note', 'happened_on'];

    protected $casts = ['closed_flag' => 'boolean', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
