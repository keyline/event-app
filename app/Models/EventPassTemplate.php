<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventPassTemplate extends Model
{
    protected $fillable = ['event_id', 'background_image', 'config', 'status'];

    protected function casts(): array
    {
        return ['config' => 'array'];
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
