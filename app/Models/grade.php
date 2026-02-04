<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'semester',
        'tahun_ajaran',
        'mata_pelajaran',
        'nilai_pengetahuan',
        'nilai_keterampilan',
        'nilai_akhir',
        'predikat',
        'deskripsi'
    ];

    /**
     * Relasi ke Student
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Hitung nilai akhir otomatis
     */
    public static function boot()
    {
        parent::boot();

        static::saving(function ($grade) {
            // Hitung nilai akhir (rata-rata pengetahuan dan keterampilan)
            if ($grade->nilai_pengetahuan && $grade->nilai_keterampilan) {
                $grade->nilai_akhir = ($grade->nilai_pengetahuan + $grade->nilai_keterampilan) / 2;
                
                // Tentukan predikat
                $grade->predikat = self::getPredikat($grade->nilai_akhir);
            }
        });
    }

    /**
     * Tentukan predikat berdasarkan nilai
     */
    public static function getPredikat($nilai)
    {
        if ($nilai >= 90) return 'A';
        if ($nilai >= 80) return 'B';
        if ($nilai >= 70) return 'C';
        if ($nilai >= 60) return 'D';
        return 'E';
    }
}
