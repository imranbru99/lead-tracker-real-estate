<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadTrackerRealEstateSupply extends Model
{
    protected $table = 'b0406_supply';

    protected $fillable = ['currency_code', 'last_cost', 'next_delivery', 'contract_until', 'quality_ok', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
