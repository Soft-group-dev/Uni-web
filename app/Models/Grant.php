<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Grant extends Model
{
    use HasFactory, Searchable;

    protected $fillable = [
        'user_id',
        'fio',
        'faculty',
        'direction',
        'course',
        'group',
        'phone',
        'email',
        'gpa',
        'absences',
        'lang',
        'lang_certificate',
        'works',
        'files',
        'registrar_status',
        'admin_status',
        'status',
        'grant_score',

    ];

    protected $casts = [
        'files' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function toSearchableArray()
    {
        return [
            'fio' => $this->fio,
            'faculty' => $this->faculty,
            'direction' => $this->direction,
            'email' => $this->email,
            'phone' => $this->phone,
        ];
    }
}
