<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogTransportCrew extends Model
{
    protected $table = 'b0487_crew';

    protected $fillable = ['crew_name', 'role_title', 'phone_no', 'skill_name', 'badge_code', 'language_name'];

    protected $casts = [];
}
