@extends('layouts.app')

@section('title', 'Edit Data Kesehatan - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">✏️ Edit Data Kesehatan</h2>
            <p class="text-muted mb-0">Perbarui catatan kesehatan siswa</p>
        </div>
        <a href="{{ route('health.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <!-- Info Siswa -->
    <div class="alert alert-info mb-4">
        <strong>Siswa:</strong> {{ $health->student->name }} ({{ $health->student->nis }})
    </div>

    <form action="{{ route('health.update', $health) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row g-4">
            <!-- Data Fisik -->
            <div class="col-md-12">
                <h5 class="fw-bold mb-3">📏 Data Fisik</h5>
            </div>

            <div class="col-md-4">
                <label class="form-label">Golongan Darah</label>
                <select name="blood_type" class="form-select @error('blood_type') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($bloodTypes as $type)
                    <option value="{{ $type }}" {{ old('blood_type', $health->blood_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
                @error('blood_type')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Tinggi Badan (cm)</label>
                <input type="number" step="0.01" name="height" class="form-control @error('height') is-invalid @enderror" value="{{ old('height', $health->height) }}">
                @error('height')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Berat Badan (kg)</label>
                <input type="number" step="0.01" name="weight" class="form-control @error('weight') is-invalid @enderror" value="{{ old('weight', $health->weight) }}">
                @error('weight')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            @if($health->height && $health->weight)
            <div class="col-md-12">
                <div class="alert alert-success">
                    <strong>BMI Saat Ini:</strong> {{ $health->bmi }} 
                    <span class="badge 
                        @if($health->bmi_status == 'Normal') bg-success
                        @elseif($health->bmi_status == 'Underweight') bg-warning
                        @else bg-danger
                        @endif">
                        {{ $health->bmi_status }}
                    </span>
                </div>
            </div>
            @endif

            <div class="col-md-12"><hr></div>

            <!-- Riwayat Kesehatan -->
            <div class="col-md-12">
                <h5 class="fw-bold mb-3">🩺 Riwayat Kesehatan</h5>
            </div>

            <div class="col-md-6">
                <label class="form-label">Alergi</label>
                <textarea name="allergies" rows="3" class="form-control @error('allergies') is-invalid @enderror">{{ old('allergies', $health->allergies) }}</textarea>
                @error('allergies')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Penyakit / Kondisi Medis</label>
                <textarea name="medical_conditions" rows="3" class="form-control @error('medical_conditions') is-invalid @enderror">{{ old('medical_conditions', $health->medical_conditions) }}</textarea>
                @error('medical_conditions')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Obat-obatan yang Dikonsumsi</label>
                <textarea name="medications" rows="3" class="form-control @error('medications') is-invalid @enderror">{{ old('medications', $health->medications) }}</textarea>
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
                <input type="text" name="emergency_contact" class="form-control @error('emergency_contact') is-invalid @enderror" value="{{ old('emergency_contact', $health->emergency_contact) }}">
                @error('emergency_contact')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Nomor Telepon Darurat</label>
                <input type="text" name="emergency_phone" class="form-control @error('emergency_phone') is-invalid @enderror" value="{{ old('emergency_phone', $health->emergency_phone) }}">
                @error('emergency_phone')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12"><hr></div>

            <!-- Catatan -->
            <div class="col-md-12">
                <label class="form-label">Catatan Tambahan</label>
                <textarea name="notes" rows="4" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $health->notes) }}</textarea>
                @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save me-2"></i> Update Data Kesehatan
            </button>
            <a href="{{ route('health.index') }}" class="btn btn-secondary btn-lg">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
