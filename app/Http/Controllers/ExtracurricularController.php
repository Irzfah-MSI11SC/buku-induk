<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\Student;
use Illuminate\Http\Request;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $activities = Extracurricular::with('student')->paginate(20);
        return view('admin.extracurricular.index', compact('activities'));
    }

    public function show(Extracurricular $extracurricular)
    {
        return view('admin.extracurricular.show', compact('extracurricular'));
    }

    public function create()
    {
        $students = Student::orderBy('name')->get();
        return view('admin.extracurricular.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'name' => 'required',
            'year' => 'required|digits:4'
        ]);

        Extracurricular::create($request->all());

        return redirect()
            ->route('extracurricular.index')
            ->with('success', 'Data ekstrakurikuler berhasil ditambahkan');
    }

    public function edit(Extracurricular $extracurricular)
    {
        $students = Student::orderBy('name')->get();
        return view('admin.extracurricular.edit', compact('extracurricular', 'students'));
    }

    public function update(Request $request, Extracurricular $extracurricular)
    {
        $request->validate([
            'student_id' => 'required',
            'name' => 'required',
            'year' => 'required|digits:4'
        ]);

        $extracurricular->update($request->all());

        return redirect()
            ->route('extracurricular.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Extracurricular $extracurricular)
    {
        $extracurricular->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }
}
