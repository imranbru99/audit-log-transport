<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogTransportCash extends Model
{
    protected $table = 'b0487_cash';

    protected $fillable = ['money_title', 'payer_name', 'net_amount', 'tax_amount', 'method_name', 'reference_code'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
