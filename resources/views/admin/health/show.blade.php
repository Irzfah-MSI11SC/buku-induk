@extends('layouts.app')

@section('title', 'Detail Data Kesehatan - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">🏥 Detail Data Kesehatan</h2>
            <p class="text-muted mb-0">Informasi lengkap kesehatan siswa</p>
        </div>
        <div>
            <a href="{{ route('health.edit', $health) }}" class="btn btn-warning me-2">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <a href="{{ route('health.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Info Siswa -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-person-circle me-2"></i> Informasi Siswa
                    </h5>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center" 
                             style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-size: 3rem;">
                            @if($health->student->gender == 'L')
                                <i class="bi bi-person"></i>
                            @else
                                <i class="bi bi-person-dress"></i>
                            @endif
                        </div>
                    </div>
                    
                    <h5 class="fw-bold mb-1">{{ $health->student->name }}</h5>
                    <p class="text-muted mb-3">{{ $health->student->nis }}</p>
                    
                    <div class="mb-2">
                        @if($health->student->gender == 'L')
                            <span class="badge bg-primary">Laki-laki</span>
                        @else
                            <span class="badge bg-danger">Perempuan</span>
                        @endif
                    </div>
                    
                    @if($health->student->class)
                    <p class="mb-0 text-muted">
                        <i class="bi bi-mortarboard me-1"></i> {{ $health->student->class }}
                    </p>
                    @endif

                    <div class="mt-3">
                        <a href="{{ route('students.show', $health->student) }}" class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-eye me-1"></i> Lihat Profil Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Fisik -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-rulers me-2"></i> Data Fisik
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="text-muted small">Golongan Darah</label>
                            @if($health->blood_type)
                                <h4 class="fw-bold mb-0">
                                    <span class="badge 
                                        @if($health->blood_type == 'A') bg-danger
                                        @elseif($health->blood_type == 'B') bg-primary
                                        @elseif($health->blood_type == 'AB') bg-warning
                                        @else bg-success
                                        @endif"
                                        style="font-size: 1.5rem; padding: 10px 20px;">
                                        {{ $health->blood_type }}
                                    </span>
                                </h4>
                            @else
                                <p class="text-muted">Belum diisi</p>
                            @endif
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted small">Tinggi Badan</label>
                            <h4 class="fw-bold mb-0">
                                {{ $health->height ? $health->height . ' cm' : '-' }}
                            </h4>
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted small">Berat Badan</label>
                            <h4 class="fw-bold mb-0">
                                {{ $health->weight ? $health->weight . ' kg' : '-' }}
                            </h4>
                        </div>

                        <div class="col-md-3">
                            <label class="text-muted small">BMI</label>
                            @if($health->bmi)
                                <h4 class="fw-bold mb-0">{{ $health->bmi }}</h4>
                                <span class="badge 
                                    @if($health->bmi_status == 'Normal') bg-success
                                    @elseif($health->bmi_status == 'Underweight') bg-warning
                                    @else bg-danger
                                    @endif">
                                    {{ $health->bmi_status }}
                                </span>
                            @else
                                <p class="text-muted">-</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kontak Darurat -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-telephone-fill me-2 text-danger"></i> Kontak Darurat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="text-muted small">Nama Kontak</label>
                            <p class="fw-semibold mb-0">{{ $health->emergency_contact ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Nomor Telepon</label>
                            <p class="fw-semibold mb-0">
                                @if($health->emergency_phone)
                                    <a href="tel:{{ $health->emergency_phone }}" class="text-decoration-none">
                                        <i class="bi bi-telephone me-1"></i> {{ $health->emergency_phone }}
                                    </a>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Kesehatan -->
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-heart-pulse me-2 text-danger"></i> Riwayat Kesehatan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="text-muted small">Alergi</label>
                            <p class="mb-0" style="white-space: pre-line;">{{ $health->allergies ?? 'Tidak ada' }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted small">Penyakit / Kondisi Medis</label>
                            <p class="mb-0" style="white-space: pre-line;">{{ $health->medical_conditions ?? 'Tidak ada' }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="text-muted small">Obat-obatan</label>
                            <p class="mb-0" style="white-space: pre-line;">{{ $health->medications ?? 'Tidak ada' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Catatan -->
        @if($health->notes)
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-chat-left-text me-2"></i> Catatan Tambahan
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0" style="white-space: pre-line;">{{ $health->notes }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Metadata -->
        <div class="col-md-12">
            <div class="card border-0 bg-light">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bi bi-calendar-plus me-1"></i> 
                                Dibuat: {{ $health->created_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bi bi-calendar-check me-1"></i> 
                                Terakhir Update: {{ $health->updated_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="col-md-12">
            <div class="d-flex gap-2">
                <a href="{{ route('health.edit', $health) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit Data
                </a>
                <form action="{{ route('health.destroy', $health) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data kesehatan ini?')">
                        <i class="bi bi-trash me-1"></i> Hapus Data
                    </button>
                </form>
                <a href="{{ route('health.index') }}" class="btn btn-secondary ms-auto">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
