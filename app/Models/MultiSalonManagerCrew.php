<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiSalonManagerCrew extends Model
{
    protected $table = 'b0693_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'station_name', 'skill_name', 'overtime_ok', 'crew_note'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'overtime_ok' => 'boolean'];
}
