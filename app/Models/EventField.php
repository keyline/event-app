<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventField extends Model
{
    protected $fillable = ['event_id', 'field_label', 'field_name', 'field_type', 'is_required', 'options', 'sort_order', 'status'];

    protected function casts(): array
    {
        return ['is_required' => 'boolean', 'options' => 'array'];
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
