<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'student_id', 'type', 'event', 'year', 'achievement_level'
    ];

    protected $casts = ['year' => 'integer'];

    public function student() { return $this->belongsTo(Student::class); }
}
