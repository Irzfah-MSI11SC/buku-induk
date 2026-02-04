@extends('layouts.app')

@section('title', 'Edit Prestasi - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">✏️ Edit Prestasi</h2>
            <p class="text-muted mb-0">Perbarui data prestasi siswa</p>
        </div>
        <a href="{{ route('achievements.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <form action="{{ route('achievements.update', $achievement) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row g-4">
            <!-- Pilih Siswa -->
            <div class="col-md-6">
                <label class="form-label">Pilih Siswa <span class="text-danger">*</span></label>
                <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ old('student_id', $achievement->student_id) == $student->id ? 'selected' : '' }}>
                        {{ $student->nis }} - {{ $student->name }}
                    </option>
                    @endforeach
                </select>
                @error('student_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Nama Prestasi -->
            <div class="col-md-6">
                <label class="form-label">Nama Prestasi <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $achievement->title) }}" required>
                @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Kategori -->
            <div class="col-md-4">
                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                <select name="category" class="form-select @error('category') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                    <option value="{{ $category }}" {{ old('category', $achievement->category) == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                    @endforeach
                </select>
                @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Level Kompetisi -->
            <div class="col-md-4">
                <label class="form-label">Level Kompetisi <span class="text-danger">*</span></label>
                <select name="level" class="form-select @error('level') is-invalid @enderror" required>
                    <option value="">-- Pilih Level --</option>
                    @foreach($levels as $level)
                    <option value="{{ $level }}" {{ old('level', $achievement->level) == $level ? 'selected' : '' }}>
                        {{ $level }}
                    </option>
                    @endforeach
                </select>
                @error('level')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Peringkat -->
            <div class="col-md-4">
                <label class="form-label">Peringkat <span class="text-danger">*</span></label>
                <select name="rank" class="form-select @error('rank') is-invalid @enderror" required>
                    <option value="">-- Pilih Peringkat --</option>
                    @foreach($ranks as $rank)
                    <option value="{{ $rank }}" {{ old('rank', $achievement->rank) == $rank ? 'selected' : '' }}>
                        {{ $rank }}
                    </option>
                    @endforeach
                </select>
                @error('rank')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Penyelenggara -->
            <div class="col-md-6">
                <label class="form-label">Penyelenggara</label>
                <input type="text" name="organizer" class="form-control @error('organizer') is-invalid @enderror" value="{{ old('organizer', $achievement->organizer) }}">
                @error('organizer')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tahun -->
            <div class="col-md-3">
                <label class="form-label">Tahun <span class="text-danger">*</span></label>
                <input type="text" name="year" class="form-control @error('year') is-invalid @enderror" value="{{ old('year', $achievement->year) }}" required>
                @error('year')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tanggal -->
            <div class="col-md-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', $achievement->date?->format('Y-m-d')) }}">
                @error('date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Sertifikat Lama -->
            @if($achievement->certificate)
            <div class="col-md-12">
                <label class="form-label">Sertifikat Saat Ini</label>
                <div class="alert alert-info">
                    <i class="bi bi-file-earmark-check me-2"></i>
                    <a href="{{ Storage::url($achievement->certificate) }}" target="_blank" class="text-decoration-none">
                        Lihat Sertifikat
                    </a>
                </div>
            </div>
            @endif

            <!-- Upload Sertifikat Baru -->
            <div class="col-md-12">
                <label class="form-label">Upload Sertifikat Baru (Opsional)</label>
                <input type="file" name="certificate" class="form-control @error('certificate') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png">
                @error('certificate')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Format yang diizinkan: PDF, JPG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.</small>
            </div>

            <!-- Deskripsi -->
            <div class="col-md-12">
                <label class="form-label">Deskripsi / Catatan</label>
                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $achievement->description) }}</textarea>
                @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save me-2"></i> Update Prestasi
            </button>
            <a href="{{ route('achievements.index') }}" class="btn btn-secondary btn-lg">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
