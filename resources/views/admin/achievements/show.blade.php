@extends('layouts.app')

@section('title', 'Detail Prestasi - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">🏆 Detail Prestasi</h2>
            <p class="text-muted mb-0">Informasi lengkap pencapaian siswa</p>
        </div>
        <div>
            <a href="{{ route('achievements.edit', $achievement) }}" class="btn btn-warning me-2">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <a href="{{ route('achievements.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Informasi Siswa -->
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
                            @if($achievement->student->gender == 'L')
                                <i class="bi bi-person"></i>
                            @else
                                <i class="bi bi-person-dress"></i>
                            @endif
                        </div>
                    </div>
                    
                    <h5 class="fw-bold mb-1">{{ $achievement->student->name }}</h5>
                    <p class="text-muted mb-3">{{ $achievement->student->nis }}</p>
                    
                    <div class="mb-2">
                        @if($achievement->student->gender == 'L')
                            <span class="badge bg-primary">Laki-laki</span>
                        @else
                            <span class="badge bg-danger">Perempuan</span>
                        @endif
                    </div>
                    
                    @if($achievement->student->class)
                    <p class="mb-0 text-muted">
                        <i class="bi bi-mortarboard me-1"></i> {{ $achievement->student->class }}
                    </p>
                    @endif

                    <div class="mt-3">
                        <a href="{{ route('students.show', $achievement->student) }}" class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-eye me-1"></i> Lihat Profil Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Prestasi -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-trophy-fill me-2"></i> Detail Prestasi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label class="text-muted small">Nama Prestasi</label>
                            <h4 class="fw-bold mb-0">{{ $achievement->title }}</h4>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="text-muted small">Kategori</label>
                            <p class="mb-0">
                                <span class="badge 
                                    @if($achievement->category == 'Akademik') bg-primary
                                    @elseif($achievement->category == 'Olahraga') bg-danger
                                    @elseif($achievement->category == 'Seni') bg-warning
                                    @else bg-info
                                    @endif"
                                    style="font-size: 1rem; padding: 8px 15px;">
                                    {{ $achievement->category }}
                                </span>
                            </p>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="text-muted small">Level Kompetisi</label>
                            <p class="mb-0">
                                <span class="badge 
                                    @if($achievement->level == 'Internasional') bg-danger
                                    @elseif($achievement->level == 'Nasional') bg-primary
                                    @elseif($achievement->level == 'Provinsi') bg-info
                                    @else bg-secondary
                                    @endif"
                                    style="font-size: 1rem; padding: 8px 15px;">
                                    {{ $achievement->level }}
                                </span>
                            </p>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="text-muted small">Peringkat</label>
                            <p class="mb-0">
                                <span class="badge 
                                    @if(str_contains($achievement->rank, 'Juara 1')) bg-warning
                                    @elseif(str_contains($achievement->rank, 'Juara 2')) bg-secondary
                                    @elseif(str_contains($achievement->rank, 'Juara 3')) bg-success
                                    @else bg-light text-dark
                                    @endif"
                                    style="font-size: 1rem; padding: 8px 15px;">
                                    {{ $achievement->rank }}
                                </span>
                            </p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Penyelenggara</label>
                            <p class="fw-semibold mb-0">{{ $achievement->organizer ?? '-' }}</p>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="text-muted small">Tahun</label>
                            <p class="fw-semibold mb-0">{{ $achievement->year }}</p>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label class="text-muted small">Tanggal</label>
                            <p class="fw-semibold mb-0">
                                {{ $achievement->date ? $achievement->date->format('d F Y') : '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Deskripsi -->
        @if($achievement->description)
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-chat-left-text me-2"></i> Deskripsi
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0" style="white-space: pre-line;">{{ $achievement->description }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Sertifikat -->
        @if($achievement->certificate)
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-file-earmark-pdf me-2"></i> Sertifikat
                    </h5>
                </div>
                <div class="card-body text-center">
                    @if(str_ends_with($achievement->certificate, '.pdf'))
                        <i class="bi bi-file-earmark-pdf text-danger" style="font-size: 5rem;"></i>
                        <p class="mt-3 mb-3">File Sertifikat (PDF)</p>
                    @else
                        <img src="{{ Storage::url($achievement->certificate) }}" alt="Sertifikat" class="img-fluid rounded shadow-sm mb-3" style="max-height: 400px;">
                    @endif
                    
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ Storage::url($achievement->certificate) }}" target="_blank" class="btn btn-primary">
                            <i class="bi bi-eye me-2"></i> Lihat Sertifikat
                        </a>
                        <a href="{{ Storage::url($achievement->certificate) }}" download class="btn btn-success">
                            <i class="bi bi-download me-2"></i> Download
                        </a>
                    </div>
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
                                Dibuat: {{ $achievement->created_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bi bi-calendar-check me-1"></i> 
                                Terakhir Update: {{ $achievement->updated_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="col-md-12">
            <div class="d-flex gap-2">
                <a href="{{ route('achievements.edit', $achievement) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit Prestasi
                </a>
                <form action="{{ route('achievements.destroy', $achievement) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus prestasi ini?')">
                        <i class="bi bi-trash me-1"></i> Hapus Prestasi
                    </button>
                </form>
                <a href="{{ route('achievements.index') }}" class="btn btn-secondary ms-auto">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
