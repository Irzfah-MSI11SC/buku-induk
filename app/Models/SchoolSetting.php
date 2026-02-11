<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    protected $table = 'school_settings';

    protected $fillable = [
        'school_name',
        'school_address',
        'school_phone',
        'npsn',
        'academic_year',
    ];
}
