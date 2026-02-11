<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AchievementController extends Controller
{
    /* =======================
     * INDEX
     * ======================= */
    public function index(Request $request)
    {
        $query = Achievement::with('student');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhereHas('student', function ($s) use ($request) {
                      $s->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        return view('admin.achievements.index', [
            'achievements'  => $query->latest()->paginate(10)->withQueryString(),
            'totalPrestasi' => Achievement::count(),
            'akademik'      => Achievement::where('category', 'Akademik')->count(),
            'olahraga'      => Achievement::where('category', 'Olahraga')->count(),
            'seni'          => Achievement::where('category', 'Seni')->count(),
        ]);
    }

    /* =======================
     * CREATE
     * ======================= */
    public function create()
    {
        return view('admin.achievements.create', [
            'students'   => Student::orderBy('name')->get(),
            'categories' => ['Akademik', 'Olahraga', 'Seni'],
            'levels'     => ['Sekolah', 'Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional'],
            'ranks'      => ['Juara 1', 'Juara 2', 'Juara 3', 'Harapan', 'Partisipasi'],
        ]);
    }

    /* =======================
     * STORE
     * ======================= */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'  => 'required|exists:students,id',
            'title'       => 'required|string|max:255',
            'category'    => 'required|string',
            'level'       => 'required|string',
            'rank'        => 'required|string',
            'organizer'   => 'nullable|string|max:255',
            'year'        => 'required|digits:4',
            'date'        => 'nullable|date',
            'certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('certificate')) {
            $validated['certificate'] = $request->file('certificate')
                ->store('certificates', 'public');
        }

        Achievement::create($validated);

        return redirect()
            ->route('achievements.index')
            ->with('success', 'Prestasi berhasil ditambahkan');
    }

    /* =======================
     * SHOW
     * ======================= */
    public function show(Achievement $achievement)
    {
        return view('admin.achievements.show', compact('achievement'));
    }

    /* =======================
     * EDIT
     * ======================= */
    public function edit(Achievement $achievement)
    {
        return view('admin.achievements.edit', [
            'achievement' => $achievement,
            'students'    => Student::orderBy('name')->get(),
            'categories'  => ['Akademik', 'Olahraga', 'Seni'],
            'levels'      => ['Sekolah', 'Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional'],
            'ranks'       => ['Juara 1', 'Juara 2', 'Juara 3', 'Harapan', 'Partisipasi'],
        ]);
    }

    /* =======================
     * UPDATE
     * ======================= */
    public function update(Request $request, Achievement $achievement)
    {
        $validated = $request->validate([
            'student_id'  => 'required|exists:students,id',
            'title'       => 'required|string|max:255',
            'category'    => 'required|string',
            'level'       => 'required|string',
            'rank'        => 'required|string',
            'organizer'   => 'nullable|string|max:255',
            'year'        => 'required|digits:4',
            'date'        => 'nullable|date',
            'certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'description' => 'nullable|string',
        ]);

        if ($request->hasFile('certificate')) {
            // hapus sertifikat lama
            if ($achievement->certificate) {
                Storage::disk('public')->delete($achievement->certificate);
            }

            $validated['certificate'] = $request->file('certificate')
                ->store('certificates', 'public');
        }

        $achievement->update($validated);

        return redirect()
            ->route('achievements.index')
            ->with('success', 'Prestasi berhasil diperbarui');
    }

    /* =======================
     * DESTROY
     * ======================= */
    public function destroy(Achievement $achievement)
    {
        if ($achievement->certificate) {
            Storage::disk('public')->delete($achievement->certificate);
        }

        $achievement->delete();

        return back()->with('success', 'Prestasi berhasil dihapus');
    }
}
