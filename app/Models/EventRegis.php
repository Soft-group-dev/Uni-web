<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventRegis extends Model
{
    protected $table = 'event_registrations';

    protected $fillable = [
        'event_id',
        'full_name',
        'email',
        'phone',
        'you_are',
        'status',
    ];

    public function event()
    {
        return $this->belongsTo(Events::class, 'event_id');
    }
}
