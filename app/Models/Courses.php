<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courses extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_name',
        'telegram',
        'title',
        'short_content',
        'description',
        'image',
        'price',
        'teacher_id'
    ];


   
}
