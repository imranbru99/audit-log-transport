<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogTransportDiary extends Model
{
    protected $table = 'b0487_diary';

    protected $fillable = ['entry_title', 'happened_on', 'entry_body', 'witness_name', 'public_flag', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'public_flag' => 'boolean'];
}
