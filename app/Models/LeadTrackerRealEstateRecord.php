<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadTrackerRealEstateRecord extends Model
{
    protected $table = 'b0406_record';

    protected $fillable = ['property_code', 'address_line', 'agent_name', 'opened_on', 'quantity_count', 'condition_note'];

    protected $casts = ['opened_on' => 'date'];
}
