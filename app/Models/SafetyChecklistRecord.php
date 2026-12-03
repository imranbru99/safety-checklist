<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyChecklistRecord extends Model
{
    protected $table = 'b0180_record';

    protected $fillable = ['checklist_name', 'site_name', 'checked_at', 'machine_code', 'priority_band', 'tax_amount'];

    protected $casts = ['checked_at' => 'datetime', 'tax_amount' => 'decimal:2'];
}
