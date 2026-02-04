@extends('layouts.app')

@section('title', 'Laporan Data Siswa - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">📋 Laporan Data Siswa</h2>
            <p class="text-muted mb-0">Laporan lengkap data siswa dengan filter & export</p>
        </div>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <!-- Filter & Export -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.students') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="gender" class="form-select">
                        <option value="">-- Semua --</option>
                        <option value="L" {{ request('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ request('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Agama</label>
                    <select name="religion" class="form-select">
                        <option value="">-- Semua --</option>
                        <option value="Islam" {{ request('religion') == 'Islam' ? 'selected' : '' }}>Islam</option>
                        <option value="Kristen" {{ request('religion') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                        <option value="Katolik" {{ request('religion') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                        <option value="Hindu" {{ request('religion') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                        <option value="Buddha" {{ request('religion') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                        <option value="Konghucu" {{ request('religion') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="class" class="form-control" placeholder="Contoh: X IPA 1" value="{{ request('class') }}">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                        <a href="{{ route('reports.students') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistik Filtered -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Total Data</h6>
                    <h3 class="fw-bold mb-0">{{ $students->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Laki-laki</h6>
                    <h3 class="fw-bold mb-0">{{ $students->where('gender', 'L')->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Perempuan</h6>
                    <h3 class="fw-bold mb-0">{{ $students->where('gender', 'P')->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-2">Export PDF</h6>
                        <form method="GET" action="{{ route('reports.students.export') }}">
                            <input type="hidden" name="gender" value="{{ request('gender') }}">
                            <input type="hidden" name="religion" value="{{ request('religion') }}">
                            <input type="hidden" name="class" value="{{ request('class') }}">
                            <button type="submit" class="btn btn-light btn-sm">
                                <i class="bi bi-file-pdf me-1"></i> Download
                            </button>
                        </form>
                    </div>
                    <i class="bi bi-file-earmark-pdf" style="font-size: 3rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Data Siswa -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="bi bi-table me-2"></i> Data Siswa
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">NIS</th>
                            <th width="20%">Nama Lengkap</th>
                            <th width="10%">L/P</th>
                            <th width="15%">Tempat, Tanggal Lahir</th>
                            <th width="10%">Agama</th>
                            <th width="15%">Kelas</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $student)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $student->nis }}</td>
                            <td><strong>{{ $student->name }}</strong></td>
                            <td>
                                @if($student->gender == 'L')
                                    <span class="badge bg-primary">L</span>
                                @else
                                    <span class="badge bg-danger">P</span>
                                @endif
                            </td>
                            <td>
                                {{ $student->birth_place }}, 
                                {{ $student->birth_date ? $student->birth_date->format('d/m/Y') : '-' }}
                            </td>
                            <td>{{ $student->religion }}</td>
                            <td>{{ $student->class ?? '-' }}</td>
                            <td>
                                <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Tidak ada data siswa
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
