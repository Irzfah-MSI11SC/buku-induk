@extends('layouts.app')

@section('title', 'Edit Nilai Akademik - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">✏️ Edit Nilai Akademik</h2>
            <p class="text-muted mb-0">
                Edit nilai siswa per mata pelajaran
            </p>
        </div>
        <a href="{{ route('academic.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <form action="{{ route('academic.update', $academic) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">

            {{-- Siswa --}}
            <div class="col-md-12">
                <label class="form-label">
                    Pilih Siswa <span class="text-danger">*</span>
                </label>
                <select name="student_id" class="form-select" required>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}"
                            {{ $academic->student_id == $student->id ? 'selected' : '' }}>
                            {{ $student->nis }} - {{ $student->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Semester --}}
            <div class="col-md-6">
                <label class="form-label">Semester</label>
                <select name="semester" class="form-select" required>
                    @foreach($semesters as $semester)
                        <option value="{{ $semester }}"
                            {{ $academic->semester == $semester ? 'selected' : '' }}>
                            {{ $semester }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tahun --}}
            <div class="col-md-6">
                <label class="form-label">Tahun Ajaran</label>
                <input type="number"
                       name="year"
                       class="form-control"
                       value="{{ old('year', $academic->year) }}"
                       required>
            </div>

            <div class="col-md-12">
                <hr>
                <h5 class="fw-bold mb-3">📖 Nilai Mata Pelajaran</h5>
            </div>

            {{-- Nilai per Mapel --}}
            <div class="row">
                @foreach($subjects as $subject)
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ $subject }}</label>
                        <input type="number"
                               name="subjects_scores[{{ $subject }}]"
                               class="form-control"
                               min="0"
                               max="100"
                               placeholder="0 - 100"
                               value="{{ old(
                                   'subjects_scores.' . $subject,
                                   $academic->subjects_scores[$subject] ?? ''
                               ) }}">
                    </div>
                @endforeach
            </div>

            {{-- Catatan (opsional, future ready) --}}
            <div class="col-md-12">
                <label class="form-label">Catatan Guru</label>
                <textarea name="notes"
                          class="form-control"
                          rows="3"
                          placeholder="Opsional">{{ old('notes', $academic->notes ?? '') }}</textarea>
            </div>

        </div>

        <div class="mt-4 pt-3 border-top d-flex gap-2">
            <button class="btn btn-primary btn-lg">
                <i class="bi bi-save me-2"></i> Simpan Perubahan
            </button>
            <a href="{{ route('academic.index') }}" class="btn btn-secondary btn-lg">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
