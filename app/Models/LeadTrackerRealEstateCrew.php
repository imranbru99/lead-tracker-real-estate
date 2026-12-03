<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadTrackerRealEstateCrew extends Model
{
    protected $table = 'b0406_crew';

    protected $fillable = ['phone_no', 'hired_on', 'skill_name', 'crew_note', 'emergency_name', 'language_name'];

    protected $casts = ['hired_on' => 'date'];
}
