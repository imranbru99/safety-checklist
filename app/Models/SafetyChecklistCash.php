<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyChecklistCash extends Model
{
    protected $table = 'b0180_cash';

    protected $fillable = ['payer_name', 'issued_on', 'net_amount', 'method_name', 'money_state', 'chase_on'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date'];
}
