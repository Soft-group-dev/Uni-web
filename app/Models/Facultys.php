<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facultys extends Model
{
     protected $table = 'facultys';

    protected $fillable = ['name', 'code', 'dean_name', 'phone', 'email'];
}
