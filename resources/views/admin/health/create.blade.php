@extends('layouts.app')

@section('title', 'Tambah Data Kesehatan - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">🏥 Tambah Data Kesehatan</h2>
            <p class="text-muted mb-0">Input catatan kesehatan & medis siswa</p>
        </div>
        <a href="{{ route('health.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <form action="{{ route('health.store') }}" method="POST">
        @csrf
        
        <div class="row g-4">
            <!-- Pilih Siswa -->
            <div class="col-md-12">
                <label class="form-label">Pilih Siswa <span class="text-danger">*</span></label>
                <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->nis }} - {{ $student->name }}
                    </option>
                    @endforeach
                </select>
                @error('student_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if($students->isEmpty())
                <small class="text-warning">⚠️ Semua siswa sudah memiliki data kesehatan</small>
                @endif
            </div>

            <div class="col-md-12"><hr></div>

            <!-- Data Fisik -->
            <div class="col-md-12">
                <h5 class="fw-bold mb-3">📏 Data Fisik</h5>
            </div>

            <div class="col-md-4">
                <label class="form-label">Golongan Darah</label>
                <select name="blood_type" class="form-select @error('blood_type') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($bloodTypes as $type)
                    <option value="{{ $type }}" {{ old('blood_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
                @error('blood_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Tinggi Badan (cm)</label>
                <input type="number" step="0.01" name="height" class="form-control @error('height') is-invalid @enderror" value="{{ old('height') }}" placeholder="165.5">
                @error('height')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Berat Badan (kg)</label>
                <input type="number" step="0.01" name="weight" class="form-control @error('weight') is-invalid @enderror" value="{{ old('weight') }}" placeholder="55.5">
                @error('weight')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12"><hr></div>

            <!-- Riwayat Kesehatan -->
            <div class="col-md-12">
                <h5 class="fw-bold mb-3">🩺 Riwayat Kesehatan</h5>
            </div>

            <div class="col-md-6">
                <label class="form-label">Alergi</label>
                <textarea name="allergies" rows="3" class="form-control @error('allergies') is-invalid @enderror" placeholder="Contoh: Alergi udang, kacang, debu, dll">{{ old('allergies') }}</textarea>
                @error('allergies')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Penyakit / Kondisi Medis</label>
                <textarea name="medical_conditions" rows="3" class="form-control @error('medical_conditions') is-invalid @enderror" placeholder="Contoh: Asma, diabetes, jantung, dll">{{ old('medical_conditions') }}</textarea>
                @error('medical_conditions')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Obat-obatan yang Dikonsumsi</label>
                <textarea name="medications" rows="3" class="form-control @error('medications') is-invalid @enderror" placeholder="Contoh: Inhaler untuk asma, insulin, dll">{{ old('medications') }}</textarea>
                @error('medications')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12"><hr></div>

            <!-- Kontak Darurat -->
            <div class="col-md-12">
                <h5 class="fw-bold mb-3">📞 Kontak Darurat</h5>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Kontak Darurat</label>
                <input type="text" name="emergency_contact" class="form-control @error('emergency_contact') is-invalid @enderror" value="{{ old('emergency_contact') }}" placeholder="Nama orang tua / wali">
                @error('emergency_contact')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Nomor Telepon Darurat</label>
                <input type="text" name="emergency_phone" class="form-control @error('emergency_phone') is-invalid @enderror" value="{{ old('emergency_phone') }}" placeholder="08123456789">
                @error('emergency_phone')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12"><hr></div>

            <!-- Catatan -->
            <div class="col-md-12">
                <label class="form-label">Catatan Tambahan</label>
                <textarea name="notes" rows="4" class="form-control @error('notes') is-invalid @enderror" placeholder="Catatan medis lainnya yang perlu diketahui...">{{ old('notes') }}</textarea>
                @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save me-2"></i> Simpan Data Kesehatan
            </button>
            <a href="{{ route('health.index') }}" class="btn btn-secondary btn-lg">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
