<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dormitory extends Model
{
     protected $fillable = ['name', 'address', 'capacity', 'available_slots', 'rules', 'image','category'];

    public function applications()
    {
        return $this->hasMany(DormitoryApp::class);
    }
}
