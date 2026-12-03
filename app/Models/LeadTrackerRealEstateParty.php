<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadTrackerRealEstateParty extends Model
{
    protected $table = 'b0406_party';

    protected $fillable = ['account_name', 'contact_name', 'since_on', 'due_on', 'money_amount', 'condition_note'];

    protected $casts = ['since_on' => 'date', 'due_on' => 'date', 'money_amount' => 'decimal:2'];
}
