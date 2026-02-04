<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    /**
     * Tampilkan semua nilai
     */
    public function index(Request $request)
    {
        $query = Grade::with('student');
        
        // Filter berdasarkan semester
        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }
        
        // Filter berdasarkan tahun ajaran
        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->tahun_ajaran);
        }
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }
        
        $grades = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.grades.index', compact('grades'));
    }

    /**
     * Form tambah nilai
     */
    public function create()
    {
        $students = Student::orderBy('name')->get();
        return view('admin.grades.create', compact('students'));
    }

    /**
     * Simpan nilai baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|string',
            'mata_pelajaran' => 'required|string',
            'nilai_pengetahuan' => 'required|numeric|min:0|max:100',
            'nilai_keterampilan' => 'required|numeric|min:0|max:100',
            'deskripsi' => 'nullable|string'
        ]);

        Grade::create($validated);

        return redirect()->route('grades.index')
            ->with('success', 'Data nilai berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail nilai
     */
    public function show(Grade $grade)
    {
        return view('admin.grades.show', compact('grade'));
    }

    /**
     * Form edit nilai
     */
    public function edit(Grade $grade)
    {
        $students = Student::orderBy('name')->get();
        return view('admin.grades.edit', compact('grade', 'students'));
    }

    /**
     * Update nilai
     */
    public function update(Request $request, Grade $grade)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'semester' => 'required|in:Ganjil,Genap',
            'tahun_ajaran' => 'required|string',
            'mata_pelajaran' => 'required|string',
            'nilai_pengetahuan' => 'required|numeric|min:0|max:100',
            'nilai_keterampilan' => 'required|numeric|min:0|max:100',
            'deskripsi' => 'nullable|string'
        ]);

        $grade->update($validated);

        return redirect()->route('grades.index')
            ->with('success', 'Data nilai berhasil diperbarui!');
    }

    /**
     * Hapus nilai
     */
    public function destroy(Grade $grade)
    {
        $grade->delete();

        return redirect()->route('grades.index')
            ->with('success', 'Data nilai berhasil dihapus!');
    }
}
