<?php

namespace App\Http\Controllers;

use App\Models\AcademicScore;
use App\Models\Student;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    public function index()
    {
        $scores = AcademicScore::with('student')->latest()->paginate(20);
        return view('admin.academic.index', compact('scores'));
    }

    public function create()
    {
        return view('admin.academic.create', [
            'students' => Student::orderBy('name')->get(),
            'subjects' => AcademicScore::subjects(),
            'semesters'=> AcademicScore::semesters(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'        => 'required|exists:students,id',
            'semester'          => 'required',
            'year'              => 'required|integer',
            'subjects_scores'   => 'required|array|min:1',
            'subjects_scores.*' => 'nullable|numeric|min:0|max:100',
        ]);

        $scores = array_filter(
            $request->subjects_scores,
            fn ($v) => $v !== null && $v !== ''
        );

        if (count($scores) === 0) {
            return back()
                ->withErrors(['subjects_scores' => 'Minimal isi 1 mata pelajaran'])
                ->withInput();
        }


        $average = count($scores)
            ? array_sum($scores) / count($scores)
            : 0;

        AcademicScore::create([
            'student_id'      => $request->student_id,
            'semester'        => $request->semester,
            'year'            => $request->year,
            'subjects_scores' => $scores,
            'average'         => round($average, 2),
            'rank'            => null,
        ]);

        return redirect()
            ->route('academic.index')
            ->with('success', 'Nilai akademik berhasil disimpan');
    }



    public function edit(AcademicScore $academic)
    {
        return view('admin.academic.edit', [
            'academic' => $academic,
            'students' => Student::orderBy('name')->get(),
            'subjects' => AcademicScore::subjects(),
            'semesters'=> AcademicScore::semesters(),
        ]);
    }

    public function update(Request $request, AcademicScore $academic)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'year'       => 'required|integer',
            'semester'   => 'required',
            'scores'     => 'required|array'
        ]);

        $average = collect($request->scores)->avg();

        $academic->update([
            'student_id'      => $request->student_id,
            'year'            => $request->year,
            'semester'        => $request->semester,
            'subjects_scores' => $request->scores,
            'average'         => $average,
        ]);

        return redirect()
            ->route('academic.index')
            ->with('success', 'Nilai akademik diperbarui');
    }

    public function destroy(AcademicScore $academic)
    {
        $academic->delete();
        return back()->with('success', 'Nilai akademik dihapus');
    }

    public function show(AcademicScore $academic)
    {
        $academic->load('student');

        return view('admin.academic.show', compact('academic'));
    }

}
