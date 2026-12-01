<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
       protected $fillable = [
        'title',
        'price',
        'duration',
        'degree',
        'short_content',
        'students',
        'qabul_link',
        'image',
    ];
}
