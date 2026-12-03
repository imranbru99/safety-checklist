<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyChecklistDiary extends Model
{
    protected $table = 'b0180_diary';

    protected $fillable = ['witness_name', 'minutes_spent', 'next_step', 'diary_note', 'happened_on', 'happened_at'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime'];
}
