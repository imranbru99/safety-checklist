<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafetyChecklistParty extends Model
{
    protected $table = 'b0180_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'account_note', 'external_ref', 'condition_note'];

    protected $casts = [];
}
