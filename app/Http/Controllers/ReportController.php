<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // Halaman laporan (list siswa)
    public function index()
{
    // Total siswa
    $totalStudents = Student::count();

    // Gender
    $maleStudents = Student::where('gender', 'Laki-laki')->count();
    $femaleStudents = Student::where('gender', 'Perempuan')->count();

    // Total prestasi
    $totalAchievements = Achievement::count();

    // Statistik agama
    $religionStats = Student::select('agama', DB::raw('count(*) as count'))
        ->groupBy('agama')
        ->get();

    // Prestasi per kategori
    $achievementsByCategory = Achievement::select('category', DB::raw('count(*) as count'))
        ->groupBy('category')
        ->get();

    // Prestasi per level
    $achievementsByLevel = Achievement::select('level', DB::raw('count(*) as count'))
        ->groupBy('level')
        ->get();

    // Top 10 siswa berprestasi
    $topStudents = Student::withCount('achievements')
        ->orderByDesc('achievements_count')
        ->take(10)
        ->get();

    // Prestasi terbaru
    $recentAchievements = Achievement::with('student')
        ->latest()
        ->take(10)
        ->get();

    return view('admin.reports.index', compact(
        'totalStudents',
        'maleStudents',
        'femaleStudents',
        'totalAchievements',
        'religionStats',
        'achievementsByCategory',
        'achievementsByLevel',
        'topStudents',
        'recentAchievements'
    ));
}
}
