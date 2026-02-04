@extends('layouts.app')

@section('title', 'Detail Data Wali/Orang Tua - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">👨‍👩‍👧 Detail Data Wali/Orang Tua</h2>
            <p class="text-muted mb-0">Informasi lengkap keluarga siswa</p>
        </div>
        <div>
            <a href="{{ route('guardians.edit', $guardian) }}" class="btn btn-warning me-2">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <a href="{{ route('guardians.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Info Siswa -->
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-person-circle me-2"></i> Informasi Siswa
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center" 
                                 style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-size: 2.5rem;">
                                @if($guardian->student->gender == 'L')
                                    <i class="bi bi-person"></i>
                                @else
                                    <i class="bi bi-person-dress"></i>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-10">
                            <h4 class="fw-bold mb-1">{{ $guardian->student->name }}</h4>
                            <p class="text-muted mb-2">NIS: {{ $guardian->student->nis }}</p>
                            <div class="d-flex gap-2">
                                @if($guardian->student->gender == 'L')
                                    <span class="badge bg-primary">Laki-laki</span>
                                @else
                                    <span class="badge bg-danger">Perempuan</span>
                                @endif
                                @if($guardian->student->class)
                                    <span class="badge bg-info">{{ $guardian->student->class }}</span>
                                @endif
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('students.show', $guardian->student) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i> Lihat Profil Lengkap
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Ayah -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-person-fill me-2"></i> Data Ayah
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Nama Lengkap</label>
                        <h5 class="fw-bold mb-0">{{ $guardian->father_name ?? '-' }}</h5>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">NIK</label>
                            <p class="mb-0">{{ $guardian->father_nik ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Tanggal Lahir</label>
                            <p class="mb-0">{{ $guardian->father_birth_date ? $guardian->father_birth_date->format('d F Y') : '-' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Pendidikan</label>
                            <p class="mb-0">{{ $guardian->father_education ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Pekerjaan</label>
                            <p class="mb-0">{{ $guardian->father_occupation ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Penghasilan</label>
                        <p class="mb-0">{{ $guardian->father_income ?? '-' }}</p>
                    </div>

                    <div>
                        <label class="text-muted small">Nomor Telepon</label>
                        @if($guardian->father_phone)
                            <p class="mb-0">
                                <a href="tel:{{ $guardian->father_phone }}" class="text-decoration-none">
                                    <i class="bi bi-telephone-fill me-1"></i> {{ $guardian->father_phone }}
                                </a>
                            </p>
                        @else
                            <p class="mb-0">-</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Ibu -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-person-fill me-2"></i> Data Ibu
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Nama Lengkap</label>
                        <h5 class="fw-bold mb-0">{{ $guardian->mother_name ?? '-' }}</h5>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">NIK</label>
                            <p class="mb-0">{{ $guardian->mother_nik ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Tanggal Lahir</label>
                            <p class="mb-0">{{ $guardian->mother_birth_date ? $guardian->mother_birth_date->format('d F Y') : '-' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small">Pendidikan</label>
                            <p class="mb-0">{{ $guardian->mother_education ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">Pekerjaan</label>
                            <p class="mb-0">{{ $guardian->mother_occupation ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Penghasilan</label>
                        <p class="mb-0">{{ $guardian->mother_income ?? '-' }}</p>
                    </div>

                    <div>
                        <label class="text-muted small">Nomor Telepon</label>
                        @if($guardian->mother_phone)
                            <p class="mb-0">
                                <a href="tel:{{ $guardian->mother_phone }}" class="text-decoration-none">
                                    <i class="bi bi-telephone-fill me-1"></i> {{ $guardian->mother_phone }}
                                </a>
                            </p>
                        @else
                            <p class="mb-0">-</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Wali (jika ada) -->
        @if($guardian->guardian_name)
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-person-badge-fill me-2"></i> Data Wali
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="text-muted small">Nama Lengkap</label>
                            <h5 class="fw-bold mb-0">{{ $guardian->guardian_name }}</h5>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="text-muted small">Hubungan</label>
                            <p class="mb-0">
                                <span class="badge bg-info" style="font-size: 1rem; padding: 8px 15px;">
                                    {{ $guardian->guardian_relationship ?? 'Wali' }}
                                </span>
                            </p>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="text-muted small">NIK</label>
                            <p class="mb-0">{{ $guardian->guardian_nik ?? '-' }}</p>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="text-muted small">Tanggal Lahir</label>
                            <p class="mb-0">{{ $guardian->guardian_birth_date ? $guardian->guardian_birth_date->format('d F Y') : '-' }}</p>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="text-muted small">Pendidikan</label>
                            <p class="mb-0">{{ $guardian->guardian_education ?? '-' }}</p>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="text-muted small">Pekerjaan</label>
                            <p class="mb-0">{{ $guardian->guardian_occupation ?? '-' }}</p>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="text-muted small">Penghasilan</label>
                            <p class="mb-0">{{ $guardian->guardian_income ?? '-' }}</p>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="text-muted small">Nomor Telepon</label>
                            @if($guardian->guardian_phone)
                                <p class="mb-0">
                                    <a href="tel:{{ $guardian->guardian_phone }}" class="text-decoration-none">
                                        <i class="bi bi-telephone-fill me-1"></i> {{ $guardian->guardian_phone }}
                                    </a>
                                </p>
                            @else
                                <p class="mb-0">-</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Alamat -->
        @if($guardian->address)
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-house-fill me-2 text-primary"></i> Alamat Lengkap
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0" style="white-space: pre-line;">{{ $guardian->address }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Catatan -->
        @if($guardian->notes)
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-chat-left-text me-2"></i> Catatan Tambahan
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0" style="white-space: pre-line;">{{ $guardian->notes }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Kontak Cepat -->
        <div class="col-md-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);">
                <div class="card-body text-white">
                    <h5 class="text-white mb-3">
                        <i class="bi bi-telephone-fill me-2"></i> Kontak Darurat
                    </h5>
                    <div class="row">
                        @if($guardian->father_phone)
                        <div class="col-md-4">
                            <a href="tel:{{ $guardian->father_phone }}" class="btn btn-light w-100">
                                <i class="bi bi-telephone-fill me-2"></i> Telepon Ayah
                            </a>
                        </div>
                        @endif

                        @if($guardian->mother_phone)
                        <div class="col-md-4">
                            <a href="tel:{{ $guardian->mother_phone }}" class="btn btn-light w-100">
                                <i class="bi bi-telephone-fill me-2"></i> Telepon Ibu
                            </a>
                        </div>
                        @endif

                        @if($guardian->guardian_phone)
                        <div class="col-md-4">
                            <a href="tel:{{ $guardian->guardian_phone }}" class="btn btn-light w-100">
                                <i class="bi bi-telephone-fill me-2"></i> Telepon Wali
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Metadata -->
        <div class="col-md-12">
            <div class="card border-0 bg-light">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bi bi-calendar-plus me-1"></i> 
                                Dibuat: {{ $guardian->created_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bi bi-calendar-check me-1"></i> 
                                Terakhir Update: {{ $guardian->updated_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="col-md-12">
            <div class="d-flex gap-2">
                <a href="{{ route('guardians.edit', $guardian) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit Data
                </a>
                <form action="{{ route('guardians.destroy', $guardian) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data wali/orang tua ini?')">
                        <i class="bi bi-trash me-1"></i> Hapus Data
                    </button>
                </form>
                <a href="{{ route('guardians.index') }}" class="btn btn-secondary ms-auto">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
