@extends('layouts.app')

@section('title', 'Detail Nilai Akademik - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">📚 Detail Nilai Akademik</h2>
            <p class="text-muted mb-0">Informasi lengkap nilai siswa</p>
        </div>
        <div>
            <a href="{{ route('academic.edit', $academic) }}" class="btn btn-warning me-2">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <a href="{{ route('academic.index') }}" class="btn btn-secondary">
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
                            @if($academic->student->gender == 'L')
                                <i class="bi bi-person"></i>
                            @else
                                <i class="bi bi-person-dress"></i>
                            @endif
                        </div>
                    </div>
                    
                    <h5 class="fw-bold mb-1">{{ $academic->student->name }}</h5>
                    <p class="text-muted mb-3">{{ $academic->student->nis }}</p>
                    
                    <div class="mb-2">
                        @if($academic->student->gender == 'L')
                            <span class="badge bg-primary">Laki-laki</span>
                        @else
                            <span class="badge bg-danger">Perempuan</span>
                        @endif
                    </div>
                    
                    @if($academic->student->class)
                    <p class="mb-0 text-muted">
                        <i class="bi bi-mortarboard me-1"></i> {{ $academic->student->class }}
                    </p>
                    @endif

                    <div class="mt-3">
                        <a href="{{ route('students.show', $academic->student) }}" class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-eye me-1"></i> Lihat Profil Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Nilai -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-journal-text me-2"></i> Detail Nilai
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Semester</label>
                            <h5 class="fw-bold mb-0">{{ $academic->semester }}</h5>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Tahun Ajaran</label>
                            <h5 class="fw-bold mb-0">{{ $academic->academic_year }}</h5>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="text-muted small">Mata Pelajaran</label>
                            <h4 class="fw-bold mb-0 text-primary">{{ $academic->subject }}</h4>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Nilai</label>
                            @if($academic->score)
                                <h2 class="fw-bold mb-0 text-success">{{ $academic->score }}</h2>
                            @else
                                <p class="text-muted">Belum ada nilai</p>
                            @endif
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Grade / Predikat</label>
                            @if($academic->grade)
                                <h2 class="fw-bold mb-0">
                                    <span class="badge 
                                        @if($academic->grade == 'A') bg-success
                                        @elseif($academic->grade == 'B') bg-primary
                                        @elseif($academic->grade == 'C') bg-warning
                                        @elseif($academic->grade == 'D') bg-danger
                                        @else bg-secondary
                                        @endif"
                                        style="font-size: 2rem; padding: 15px 25px;">
                                        {{ $academic->grade }}
                                    </span>
                                </h2>
                            @else
                                <p class="text-muted">Belum ada grade</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Keterangan Grade -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i> Keterangan Grade
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col">
                            <span class="badge bg-success" style="font-size: 1.2rem; padding: 10px 15px;">A</span>
                            <p class="small text-muted mt-2 mb-0">90-100</p>
                        </div>
                        <div class="col">
                            <span class="badge bg-primary" style="font-size: 1.2rem; padding: 10px 15px;">B</span>
                            <p class="small text-muted mt-2 mb-0">80-89</p>
                        </div>
                        <div class="col">
                            <span class="badge bg-warning" style="font-size: 1.2rem; padding: 10px 15px;">C</span>
                            <p class="small text-muted mt-2 mb-0">70-79</p>
                        </div>
                        <div class="col">
                            <span class="badge bg-danger" style="font-size: 1.2rem; padding: 10px 15px;">D</span>
                            <p class="small text-muted mt-2 mb-0">60-69</p>
                        </div>
                        <div class="col">
                            <span class="badge bg-secondary" style="font-size: 1.2rem; padding: 10px 15px;">E</span>
                            <p class="small text-muted mt-2 mb-0">&lt;60</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Catatan Guru -->
        @if($academic->notes)
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-chat-left-text me-2"></i> Catatan Guru
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0" style="white-space: pre-line;">{{ $academic->notes }}</p>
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
                                Dibuat: {{ $academic->created_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bi bi-calendar-check me-1"></i> 
                                Terakhir Update: {{ $academic->updated_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="col-md-12">
            <div class="d-flex gap-2">
                <a href="{{ route('academic.edit', $academic) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit Nilai
                </a>
                <form action="{{ route('academic.destroy', $academic) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus nilai ini?')">
                        <i class="bi bi-trash me-1"></i> Hapus Nilai
                    </button>
                </form>
                <a href="{{ route('academic.index') }}" class="btn btn-secondary ms-auto">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
