<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogTransportRecord extends Model
{
    protected $table = 'b0487_record';

    protected $fillable = ['unit_code', 'plate_no', 'delivered', 'opened_on', 'tax_amount', 'source_name'];

    protected $casts = ['delivered' => 'boolean', 'opened_on' => 'date', 'tax_amount' => 'decimal:2'];
}
