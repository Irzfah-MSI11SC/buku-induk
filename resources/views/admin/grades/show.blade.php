@extends('layouts.app')

@section('title', 'Detail Nilai - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">👁️ Detail Nilai</h2>
            <p class="text-muted mb-0">Informasi lengkap nilai siswa</p>
        </div>
        <div>
            <a href="{{ route('grades.edit', $grade) }}" class="btn btn-warning me-2">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <a href="{{ route('grades.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Informasi Siswa -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-person-circle me-2"></i> Informasi Siswa
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td width="40%" class="text-muted">NIS</td>
                            <td><strong>{{ $grade->student->nis }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">NISN</td>
                            <td>{{ $grade->student->nisn ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Nama Lengkap</td>
                            <td><strong>{{ $grade->student->name }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jenis Kelamin</td>
                            <td>
                                @if($grade->student->gender == 'L')
                                    <span class="badge bg-primary">Laki-laki</span>
                                @else
                                    <span class="badge bg-danger">Perempuan</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Kelas</td>
                            <td>{{ $grade->student->class ?? '-' }}</td>
                        </tr>
                    </table>
                    
                    <div class="mt-3">
                        <a href="{{ route('students.show', $grade->student) }}" class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-eye me-1"></i> Lihat Profil Siswa
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Nilai -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-clipboard-data me-2"></i> Detail Nilai
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td width="40%" class="text-muted">Mata Pelajaran</td>
                            <td><strong>{{ $grade->mata_pelajaran }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Semester</td>
                            <td>
                                <span class="badge bg-info">{{ $grade->semester }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tahun Ajaran</td>
                            <td><strong>{{ $grade->tahun_ajaran }}</strong></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Nilai Pengetahuan</td>
                            <td>
                                <span class="badge bg-primary" style="font-size: 1rem; padding: 8px 15px;">
                                    {{ number_format($grade->nilai_pengetahuan, 2) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Nilai Keterampilan</td>
                            <td>
                                <span class="badge bg-success" style="font-size: 1rem; padding: 8px 15px;">
                                    {{ number_format($grade->nilai_keterampilan, 2) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Nilai Akhir</td>
                            <td>
                                <span class="badge bg-dark" style="font-size: 1.2rem; padding: 10px 20px;">
                                    {{ number_format($grade->nilai_akhir, 2) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">Predikat</td>
                            <td>
                                <span class="badge 
                                    @if($grade->predikat == 'A') bg-success
                                    @elseif($grade->predikat == 'B') bg-primary
                                    @elseif($grade->predikat == 'C') bg-warning
                                    @else bg-danger
                                    @endif" 
                                    style="font-size: 1.5rem; padding: 12px 25px;">
                                    {{ $grade->predikat }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Deskripsi / Catatan -->
        @if($grade->deskripsi)
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-chat-left-text me-2"></i> Deskripsi / Catatan
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $grade->deskripsi }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Informasi Tambahan -->
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i> Keterangan Predikat
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <span class="badge bg-success mb-2" style="font-size: 1.2rem;">A</span>
                                <p class="mb-0 small text-muted">Sangat Baik<br>(90 - 100)</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <span class="badge bg-primary mb-2" style="font-size: 1.2rem;">B</span>
                                <p class="mb-0 small text-muted">Baik<br>(80 - 89)</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <span class="badge bg-warning mb-2" style="font-size: 1.2rem;">C</span>
                                <p class="mb-0 small text-muted">Cukup<br>(70 - 79)</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 border rounded">
                                <span class="badge bg-danger mb-2" style="font-size: 1.2rem;">D</span>
                                <p class="mb-0 small text-muted">Kurang<br>(< 70)</p>
                            </div>
                        </div>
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
                                Dibuat: {{ $grade->created_at->format('d/m/Y H:i') }} WIB
                            </small>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bi bi-calendar-check me-1"></i> 
                                Terakhir Update: {{ $grade->updated_at->format('d/m/Y H:i') }} WIB
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="col-md-12">
            <div class="d-flex gap-2">
                <a href="{{ route('grades.edit', $grade) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit Nilai
                </a>
                <form action="{{ route('grades.destroy', $grade) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus nilai ini?')">
                        <i class="bi bi-trash me-1"></i> Hapus Nilai
                    </button>
                </form>
                <a href="{{ route('grades.index') }}" class="btn btn-secondary ms-auto">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
