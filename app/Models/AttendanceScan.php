<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceScan extends Model
{
    protected $fillable = ['event_registration_id', 'event_id', 'company_id', 'scanned_by', 'scanned_at', 'scan_status', 'remarks'];

    protected function casts(): array
    {
        return ['scanned_at' => 'datetime'];
    }
}
