<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DormitoryApp extends Model
{
    protected $fillable = ['dormitory_id',  'user_id', 'name', 'faculty', 'course', 'phone', 'passport_number', 'status','message', 'category'];

    public function dormitory()
    {
        return $this->belongsTo(Dormitory::class);
    }
public function user()
{
    return $this->belongsTo(User::class);
}

}
