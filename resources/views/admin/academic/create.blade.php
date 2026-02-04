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
            <!-- Pilih Siswa -->
            <div class="col-md-12">
                <label class="form-label">Pilih Siswa <span class="text-danger">*</span></label>
                <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->nis }} - {{ $student->name }} @if($student->class)({{ $student->class }})@endif
                    </option>
                    @endforeach
                </select>
                @error('student_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12"><hr></div>

            <!-- Periode -->
            <div class="col-md-12">
                <h5 class="fw-bold mb-3">📅 Periode Akademik</h5>
            </div>

            <div class="col-md-6">
                <label class="form-label">Semester <span class="text-danger">*</span></label>
                <select name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                    <option value="">-- Pilih Semester --</option>
                    @foreach($semesters as $semester)
                    <option value="{{ $semester }}" {{ old('semester') == $semester ? 'selected' : '' }}>{{ $semester }}</option>
                    @endforeach
                </select>
                @error('semester')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                <input type="text" name="academic_year" class="form-control @error('academic_year') is-invalid @enderror" value="{{ old('academic_year') }}" placeholder="2023/2024" required>
                @error('academic_year')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Format: 2023/2024</small>
            </div>

            <div class="col-md-12"><hr></div>

            <!-- Mata Pelajaran & Nilai -->
            <div class="col-md-12">
                <h5 class="fw-bold mb-3">📖 Mata Pelajaran & Nilai</h5>
            </div>

            <div class="col-md-12">
                <label class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                <select name="subject" class="form-select @error('subject') is-invalid @enderror" required>
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    @foreach($subjects as $subject)
                    <option value="{{ $subject }}" {{ old('subject') == $subject ? 'selected' : '' }}>{{ $subject }}</option>
                    @endforeach
                </select>
                @error('subject')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Pilih mata pelajaran dari daftar atau ketik manual</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nilai (0-100)</label>
                <input type="number" step="0.01" name="score" class="form-control @error('score') is-invalid @enderror" value="{{ old('score') }}" placeholder="85.50" min="0" max="100">
                @error('score')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Grade / Predikat</label>
                <select name="grade" class="form-select @error('grade') is-invalid @enderror">
                    <option value="">-- Otomatis dari Nilai --</option>
                    <option value="A" {{ old('grade') == 'A' ? 'selected' : '' }}>A (90-100)</option>
                    <option value="B" {{ old('grade') == 'B' ? 'selected' : '' }}>B (80-89)</option>
                    <option value="C" {{ old('grade') == 'C' ? 'selected' : '' }}>C (70-79)</option>
                    <option value="D" {{ old('grade') == 'D' ? 'selected' : '' }}>D (60-69)</option>
                    <option value="E" {{ old('grade') == 'E' ? 'selected' : '' }}>E (&lt;60)</option>
                </select>
                @error('grade')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Kosongkan untuk generate otomatis dari nilai</small>
            </div>

            <div class="col-md-12">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Konversi Nilai ke Grade:</strong><br>
                    A = 90-100 | B = 80-89 | C = 70-79 | D = 60-69 | E = &lt;60
                </div>
            </div>

            <div class="col-md-12"><hr></div>

            <!-- Catatan -->
            <div class="col-md-12">
                <label class="form-label">Catatan Guru</label>
                <textarea name="notes" rows="4" class="form-control @error('notes') is-invalid @enderror" placeholder="Catatan atau komentar tentang nilai siswa (opsional)">{{ old('notes') }}</textarea>
                @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save me-2"></i> Simpan Nilai
            </button>
            <a href="{{ route('academic.index') }}" class="btn btn-secondary btn-lg">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
