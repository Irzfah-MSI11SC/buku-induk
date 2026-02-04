<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class HealthRecord extends Model
{
    protected $fillable = ['student_id', 'weight', 'height', 'health_status', 'notes'];
    protected $casts = ['weight' => 'decimal:2', 'height' => 'decimal:2'];

    public function student() { return $this->belongsTo(Student::class); 
    }
}
