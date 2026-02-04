@extends('layouts.app')

@section('title', 'Edit Nilai - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">✏️ Edit Nilai</h2>
            <p class="text-muted mb-0">Perbarui data nilai siswa</p>
        </div>
        <a href="{{ route('grades.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <form action="{{ route('grades.update', $grade) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row g-4">
            <!-- Pilih Siswa -->
            <div class="col-md-6">
                <label class="form-label">Pilih Siswa <span class="text-danger">*</span></label>
                <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ (old('student_id', $grade->student_id) == $student->id) ? 'selected' : '' }}>
                        {{ $student->nis }} - {{ $student->name }}
                    </option>
                    @endforeach
                </select>
                @error('student_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Mata Pelajaran -->
            <div class="col-md-6">
                <label class="form-label">Mata Pelajaran <span class="text-danger">*</span></label>
                <input type="text" name="mata_pelajaran" class="form-control @error('mata_pelajaran') is-invalid @enderror" value="{{ old('mata_pelajaran', $grade->mata_pelajaran) }}" placeholder="Contoh: Matematika" required>
                @error('mata_pelajaran')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Semester -->
            <div class="col-md-4">
                <label class="form-label">Semester <span class="text-danger">*</span></label>
                <select name="semester" class="form-select @error('semester') is-invalid @enderror" required>
                    <option value="">-- Pilih Semester --</option>
                    <option value="Ganjil" {{ old('semester', $grade->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="Genap" {{ old('semester', $grade->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
                </select>
                @error('semester')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tahun Ajaran -->
            <div class="col-md-4">
                <label class="form-label">Tahun Ajaran <span class="text-danger">*</span></label>
                <input type="text" name="tahun_ajaran" class="form-control @error('tahun_ajaran') is-invalid @enderror" value="{{ old('tahun_ajaran', $grade->tahun_ajaran) }}" placeholder="2024/2025" required>
                @error('tahun_ajaran')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nilai Pengetahuan -->
            <div class="col-md-4">
                <label class="form-label">Nilai Pengetahuan (0-100) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="nilai_pengetahuan" class="form-control @error('nilai_pengetahuan') is-invalid @enderror" value="{{ old('nilai_pengetahuan', $grade->nilai_pengetahuan) }}" placeholder="85.50" required>
                @error('nilai_pengetahuan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nilai Keterampilan -->
            <div class="col-md-6">
                <label class="form-label">Nilai Keterampilan (0-100) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" name="nilai_keterampilan" class="form-control @error('nilai_keterampilan') is-invalid @enderror" value="{{ old('nilai_keterampilan', $grade->nilai_keterampilan) }}" placeholder="90.00" required>
                @error('nilai_keterampilan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Info Nilai Akhir & Predikat (Read Only) -->
            <div class="col-md-6">
                <div class="alert alert-info mb-0">
                    <strong>ℹ️ Info:</strong><br>
                    Nilai Akhir: <strong>{{ number_format($grade->nilai_akhir, 2) }}</strong> | 
                    Predikat: <strong>{{ $grade->predikat }}</strong><br>
                    <small class="text-muted">(Dihitung otomatis dari rata-rata pengetahuan & keterampilan)</small>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="col-md-12">
                <label class="form-label">Deskripsi / Catatan (Opsional)</label>
                <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Contoh: Siswa menguasai materi dengan baik...">{{ old('deskripsi', $grade->deskripsi) }}</textarea>
                @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-2"></i> Update Nilai
            </button>
            <a href="{{ route('grades.index') }}" class="btn btn-secondary">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
