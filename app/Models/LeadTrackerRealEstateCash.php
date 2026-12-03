<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadTrackerRealEstateCash extends Model
{
    protected $table = 'b0406_cash';

    protected $fillable = ['reference_code', 'approved_flag', 'money_note', 'net_amount', 'tax_amount', 'paid_amount'];

    protected $casts = ['approved_flag' => 'boolean', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
