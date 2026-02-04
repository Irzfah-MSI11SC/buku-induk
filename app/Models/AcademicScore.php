<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicScore extends Model
{
    protected $fillable = [
        'student_id', 'year', 'semester', 'subjects_scores', 'average', 'rank'
    ];

    protected $casts = [
        'subjects_scores' => 'array',  // JSON: {"Matematika": 85, "P5": 90}
        'average' => 'decimal:2',
        'year' => 'integer'
    ];

    public function student() { return $this->belongsTo(Student::class); }
}
