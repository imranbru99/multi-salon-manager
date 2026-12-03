<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiSalonManagerCash extends Model
{
    protected $table = 'b0693_cash';

    protected $fillable = ['payer_name', 'due_on', 'paid_amount', 'method_name', 'chase_on', 'late_fee'];

    protected $casts = ['due_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
