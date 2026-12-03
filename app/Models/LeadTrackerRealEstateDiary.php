<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadTrackerRealEstateDiary extends Model
{
    protected $table = 'b0406_diary';

    protected $fillable = ['location_name', 'attachment_ref', 'minutes_spent', 'cost_impact', 'public_flag', 'next_step'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
