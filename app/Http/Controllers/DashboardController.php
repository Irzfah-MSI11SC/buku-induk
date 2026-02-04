<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total semua siswa
        $totalStudents = Student::count();
        
        // Siswa laki-laki
        $maleStudents = Student::where('gender', 'L')->count();
        
        // Siswa perempuan
        $femaleStudents = Student::where('gender', 'P')->count();
        
        // Siswa yang ditambahkan hari ini
        $todayStudents = Student::whereDate('created_at', Carbon::today())->count();
        
        // 5 siswa terbaru
        $recentStudents = Student::orderBy('created_at', 'desc')->limit(5)->get();
        
        return view('admin.dashboard', compact(
            'totalStudents',
            'maleStudents',
            'femaleStudents',
            'todayStudents',
            'recentStudents'
        ));
    }
}
