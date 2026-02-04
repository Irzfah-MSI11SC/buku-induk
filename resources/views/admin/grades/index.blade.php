@extends('layouts.app')

@section('title', 'Kelola Nilai - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">📊 Kelola Nilai</h2>
            <p class="text-muted mb-0">Manajemen nilai pengetahuan & keterampilan siswa</p>
        </div>
        <a href="{{ route('grades.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Tambah Nilai
        </a>
    </div>

    <!-- Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('grades.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Semester</label>
                    <select name="semester" class="form-select">
                        <option value="">-- Semua Semester --</option>
                        <option value="Ganjil" {{ request('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ request('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" class="form-control" placeholder="2024/2025" value="{{ request('tahun_ajaran') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Cari Siswa</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama atau NIS siswa..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Mata Pelajaran</th>
                    <th>Semester</th>
                    <th>Tahun Ajaran</th>
                    <th>Nilai Pengetahuan</th>
                    <th>Nilai Keterampilan</th>
                    <th>Nilai Akhir</th>
                    <th>Predikat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grades as $index => $grade)
                <tr>
                    <td>{{ $grades->firstItem() + $index }}</td>
                    <td><strong>{{ $grade->student->nis }}</strong></td>
                    <td>{{ $grade->student->name }}</td>
                    <td>{{ $grade->mata_pelajaran }}</td>
                    <td>
                        <span class="badge bg-info">{{ $grade->semester }}</span>
                    </td>
                    <td>{{ $grade->tahun_ajaran }}</td>
                    <td>{{ $grade->nilai_pengetahuan }}</td>
                    <td>{{ $grade->nilai_keterampilan }}</td>
                    <td><strong>{{ number_format($grade->nilai_akhir, 2) }}</strong></td>
                    <td>
                        <span class="badge 
                            @if($grade->predikat == 'A') bg-success
                            @elseif($grade->predikat == 'B') bg-primary
                            @elseif($grade->predikat == 'C') bg-warning
                            @else bg-danger
                            @endif">
                            {{ $grade->predikat }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('grades.show', $grade) }}" class="btn btn-sm btn-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('grades.edit', $grade) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('grades.destroy', $grade) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data nilai ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center py-4">
                        <i class="bi bi-inbox display-4 text-muted"></i>
                        <p class="text-muted mt-2">Belum ada data nilai</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $grades->links() }}
    </div>
</div>
@endsection
