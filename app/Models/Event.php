<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['company_id', 'title', 'slug', 'description', 'event_date', 'event_time', 'venue', 'status'];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function fields()
    {
        return $this->hasMany(EventField::class)->orderBy('sort_order')->orderBy('id');
    }

    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function passTemplate()
    {
        return $this->hasOne(EventPassTemplate::class);
    }
}
