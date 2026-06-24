<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventRegistration extends Model
{
    protected $fillable = [
        'company_id', 'event_id', 'registration_no', 'qr_token', 'user_photo', 'pass_image',
        'whatsapp_phone', 'submitted_data', 'checked_in_at', 'checked_in_by',
    ];

    protected function casts(): array
    {
        return ['submitted_data' => 'array', 'checked_in_at' => 'datetime'];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function checkedInBy()
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }
}
