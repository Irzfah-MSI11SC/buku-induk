<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'student_id',
        'title',
        'category',
        'level',
        'rank',
        'year',
        'certificate'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // 🔽 INI YANG KURANG 🔽
    public static function categories()
    {
        return ['Akademik', 'Olahraga', 'Seni', 'Lainnya'];
    }

    public static function levels()
    {
        return ['Sekolah', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional'];
    }
}