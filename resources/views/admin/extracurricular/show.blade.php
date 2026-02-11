@extends('layouts.app')

@section('title', 'Detail Ekstrakurikuler - Buku Induk Digital')

@section('content')
<div class="content-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">🎯 Detail Ekstrakurikuler</h2>
            <p class="text-muted mb-0">Informasi kegiatan ekstrakurikuler siswa</p>
        </div>
        <a href="{{ route('extracurricular.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row g-4">

        {{-- Informasi Siswa --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-person-circle me-2"></i> Data Siswa
                    </h5>
                </div>
                <div class="card-body text-center">
                    <h5 class="fw-bold mb-1">
                        {{ $extracurricular->student->name }}
                    </h5>
                    <p class="text-muted mb-2">
                        {{ $extracurricular->student->nis }}
                    </p>

                    <span class="badge bg-info mb-2">
                        {{ $extracurricular->position ?? 'Anggota' }}
                    </span>

                    <p class="text-muted mb-0">
                        <i class="bi bi-calendar-event me-1"></i>
                        Tahun {{ $extracurricular->year }}
                    </p>

                    <div class="mt-3">
                        <a href="{{ route('students.show', $extracurricular->student) }}"
                           class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-eye me-1"></i> Lihat Profil Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detail Kegiatan --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-activity me-2"></i> Detail Kegiatan
                    </h5>
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="text-muted small">Nama Kegiatan</label>
                        <h4 class="fw-bold mb-0">
                            {{ $extracurricular->name }}
                        </h4>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Posisi / Jabatan</label>
                        <p class="fw-semibold mb-0">
                            {{ $extracurricular->position ?? 'Anggota' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="text-muted small">Prestasi</label>
                        <p class="fw-semibold mb-0">
                            {{ $extracurricular->achievement ?? '-' }}
                        </p>
                    </div>

                    @if($extracurricular->description)
                    <div class="mb-3">
                        <label class="text-muted small">Deskripsi</label>
                        <p class="mb-0" style="white-space: pre-line;">
                            {{ $extracurricular->description }}
                        </p>
                    </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- Metadata --}}
        <div class="col-md-12">
            <div class="card border-0 bg-light">
                <div class="card-body text-center">
                    <small class="text-muted me-4">
                        <i class="bi bi-calendar-plus me-1"></i>
                        Dibuat: {{ $extracurricular->created_at->format('d F Y, H:i') }} WIB
                    </small>
                    <small class="text-muted">
                        <i class="bi bi-calendar-check me-1"></i>
                        Update: {{ $extracurricular->updated_at->format('d F Y, H:i') }} WIB
                    </small>
                </div>
            </div>
        </div>

        {{-- Action --}}
        <div class="col-md-12">
            <div class="d-flex gap-2">
                <a href="{{ route('extracurricular.edit', $extracurricular) }}"
                   class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>

                <form action="{{ route('extracurricular.destroy', $extracurricular) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger"
                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                </form>

                <a href="{{ route('extracurricular.index') }}"
                   class="btn btn-secondary ms-auto">
                    Kembali ke Daftar
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
