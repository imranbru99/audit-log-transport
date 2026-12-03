<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogTransportSupply extends Model
{
    protected $table = 'b0487_supply';

    protected $fillable = ['supplier_name', 'item_name', 'lead_days', 'contract_until', 'supply_note', 'tax_number'];

    protected $casts = ['contract_until' => 'date'];
}
