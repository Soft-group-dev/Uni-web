<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications_admin';
    protected $fillable = ['title', 'message', 'status', 'date', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
