<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'nis',
        'nisn',
        'name',
        'photo', 
        'nickname', 
        'birth_place', 
        'birth_date',
        'gender', 
        'agama', 
        'child_order', 
        'siblings_count', 
        'address',
        'live_with', 
        'distance_to_school', 
        'weight', 
        'height', 
        'blood_type',
        'class', 
        'major', 
        'guardian_name', 
        'guardian_phone'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'weight' => 'decimal:2',
        'height' => 'decimal:2'
    ];

    public function guardians() { return $this->hasMany(Guardian::class); }
    public function healthRecords() { return $this->hasMany(HealthRecord::class); }
    public function academicScores() { return $this->hasMany(AcademicScore::class); }
    public function achievements() { return $this->hasMany(Achievement::class); }
    public function extracurriculars() { return $this->hasMany(Extracurricular::class); }
}