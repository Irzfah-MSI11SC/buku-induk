@extends('layouts.app')

@section('title', 'Tambah Nilai Akademik - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">📚 Tambah Nilai Akademik</h2>
            <p class="text-muted mb-0">Input nilai siswa per mata pelajaran</p>
        </div>
        <a href="{{ route('academic.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <form action="{{ route('academic.store') }}" method="POST">
        @csrf

        <div class="row g-4">

            {{-- Siswa --}}
            <div class="col-md-12">
                <label class="form-label">Pilih Siswa <span class="text-danger">*</span></label>
                <select name="student_id" class="form-select" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">
                            {{ $student->nis }} - {{ $student->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Semester</label>
                <select name="semester" class="form-select" required>
                    @foreach($semesters as $semester)
                        <option value="{{ $semester }}">{{ $semester }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tahun Ajaran</label>
                <input type="number" name="year" class="form-control"
                       value="{{ date('Y') }}" required>
            </div>

            <div class="col-md-12">
                <hr>
                <h5 class="fw-bold mb-3">📖 Nilai Mata Pelajaran</h5>
            </div>

            <div class="row">
                @foreach($subjects as $subject)
                <div class="col-md-4 mb-3">
                    <label class="form-label">{{ $subject }}</label>
                    <input type="number"
                        name="subjects_scores[{{ $subject }}]"
                        class="form-control"
                        min="0" max="100"
                        placeholder="0 - 100">
                </div>
                @endforeach
            </div>

            <div class="col-md-12">
                <label class="form-label">Catatan Guru</label>
                <textarea name="notes" class="form-control" rows="3"></textarea>
            </div>

        </div>

        <div class="mt-4 pt-3 border-top">
            <button class="btn btn-primary btn-lg">
                <i class="bi bi-save me-2"></i> Simpan Nilai
            </button>
            <a href="{{ route('academic.index') }}" class="btn btn-secondary btn-lg">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
