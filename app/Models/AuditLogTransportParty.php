<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogTransportParty extends Model
{
    protected $table = 'b0487_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'due_on', 'approved_flag', 'source_name'];

    protected $casts = ['credit_ok' => 'boolean', 'due_on' => 'date', 'approved_flag' => 'boolean'];
}
