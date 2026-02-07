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
        'subjects_scores' => 'array',
        'average' => 'decimal:2',
        'year' => 'integer'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public static function semesters()
    {
        return ['Ganjil', 'Genap'];
    }

    public static function subjects()
    {
        return [
            'Matematika',
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'IPA',
            'IPS',
            'Pendidikan Agama',
            'PPKn',
            'PJOK',
            'Seni Budaya',
            'Informatika',
            'P5'
        ];
    }
}

