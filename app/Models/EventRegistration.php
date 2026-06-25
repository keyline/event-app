<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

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

    public function getRouteKey(): string
    {
        return rtrim(strtr(Crypt::encryptString((string) $this->getKey()), '+/', '-_'), '=');
    }

    public function resolveRouteBinding($value, $field = null)
    {
        try {
            $encrypted = strtr((string) $value, '-_', '+/');
            $encrypted .= str_repeat('=', (4 - strlen($encrypted) % 4) % 4);

            return $this->whereKey(Crypt::decryptString($encrypted))->first();
        } catch (DecryptException) {
            return null;
        }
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
