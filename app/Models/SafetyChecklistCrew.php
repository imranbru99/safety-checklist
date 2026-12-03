<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyChecklistCrew extends Model
{
    protected $table = 'b0180_crew';

    protected $fillable = ['role_title', 'shift_name', 'hired_on', 'active_crew', 'skill_name', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
