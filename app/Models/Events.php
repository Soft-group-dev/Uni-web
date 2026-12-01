<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Events extends Model
{
    use Searchable;
     protected $fillable = [
        'title',
        'image',
        'start_time',
        'end_time',
        'address',
        'highlights',
        'organizer_name',
        'organizer_image',
        'gallery',
        'category',
        'about'
    ];

       // Registrations bilan bog‘lanish
    public function registrations()
    {
        return $this->hasMany(EventRegis::class, 'event_id');
    }


    protected $casts = [
        'highlights' =>'array' ,
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

     public function toSearchableArray()
    {
        return [
            'title' => $this->title,
            'about' => $this->about,
            'address' => $this->address,
            'category' => $this->category,
        ];
    }
}
