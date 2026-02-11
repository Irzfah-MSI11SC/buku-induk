<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Guardian;
use App\Exports\StudentsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        // ambil setting staff
        $staff = Auth::guard('staff')->user();
        $perPage = $staff->per_page ?? 20;
        $searchBy = $staff->default_search ?? 'name';

        $query = Student::with('guardians');

        // filter kelas
        if ($request->filled('class')) {
            $query->where('class', 'like', '%' . $request->class . '%');
        }

        // filter gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // search (sesuai setting)
        if ($request->filled('search')) {
            $query->where($searchBy, 'like', '%' . $request->search . '%');
        }

        $students = $query
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();

        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:students,nis,NULL,id,deleted_at,NULL',
            'nisn' => 'nullable|unique:students,nisn',
            'name' => 'required|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nickname' => 'nullable|max:100',
            'birth_place' => 'nullable|max:100',
            'birth_date' => 'nullable|date',
            'gender' => 'required|in:L,P',
            'agama' => 'nullable|max:50',
            'child_order' => 'nullable|integer',
            'siblings_count' => 'nullable|integer',
            'address' => 'nullable',
            'live_with' => 'nullable|max:100',
            'distance_to_school' => 'nullable|max:50',
            'weight' => 'nullable|numeric',
            'height' => 'nullable|numeric',
            'blood_type' => 'nullable|max:5',
            'class' => 'nullable|max:50',
            'major' => 'nullable|max:100',

            // Ayah
            'father_name' => 'nullable|max:255',
            'father_age' => 'nullable|integer',
            'father_education' => 'nullable|max:100',
            'father_job' => 'nullable|max:100',

            // Ibu
            'mother_name' => 'nullable|max:255',
            'mother_age' => 'nullable|integer',
            'mother_education' => 'nullable|max:100',
            'mother_job' => 'nullable|max:100',
        ]);

        // upload foto
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student = Student::create($validated);

        // Ayah
        if ($request->father_name) {
            Guardian::create([
                'student_id' => $student->id,
                'type' => 'ayah',
                'name' => $request->father_name,
                'age' => $request->father_age,
                'education' => $request->father_education,
                'job' => $request->father_job,
            ]);
        }

        // Ibu
        if ($request->mother_name) {
            Guardian::create([
                'student_id' => $student->id,
                'type' => 'ibu',
                'name' => $request->mother_name,
                'age' => $request->mother_age,
                'education' => $request->mother_education,
                'job' => $request->mother_job,
            ]);
        }

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function show(Student $student)
    {
        $student->load('guardians');
        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load('guardians');
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id,
            'nisn' => 'nullable|unique:students,nisn,' . $student->id,
            'name' => 'required|max:255',
            'gender' => 'required|in:L,P',
            'birth_date' => 'nullable|date',
            'class' => 'nullable|max:50',
            'major' => 'nullable|max:100',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student->update($validated);

        Guardian::updateOrCreate(
            ['student_id' => $student->id, 'type' => 'ayah'],
            [
                'name' => $request->father_name,
                'age' => $request->father_age,
                'education' => $request->father_education,
                'job' => $request->father_job,
            ]
        );

        Guardian::updateOrCreate(
            ['student_id' => $student->id, 'type' => 'ibu'],
            [
                'name' => $request->mother_name,
                'age' => $request->mother_age,
                'education' => $request->mother_education,
                'job' => $request->mother_job,
            ]
        );

        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil diperbarui');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil dihapus');
    }

    public function exportExcel()
    {
        return Excel::download(new StudentsExport, 'data_siswa.xlsx');
    }
}
