<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
       protected $fillable = [
        'title',
        'image',
        'category',
        'short_content',
        'content',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
