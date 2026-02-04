<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    protected $fillable = [
        'student_id', 'activity', 'position', 'year_joined'
    ];

    protected $casts = ['year_joined' => 'integer'];

    public function student() { return $this->belongsTo(Student::class); }
}
