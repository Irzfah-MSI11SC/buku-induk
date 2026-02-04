@extends('layouts.app')

@section('title', 'Laporan Prestasi - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">🏆 Laporan Prestasi</h2>
            <p class="text-muted mb-0">Laporan lengkap prestasi siswa dengan filter & export</p>
        </div>
        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <!-- Filter & Export -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.achievements') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        @foreach(\App\Models\Achievement::categories() as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Level</label>
                    <select name="level" class="form-select">
                        <option value="">-- Semua Level --</option>
                        @foreach(\App\Models\Achievement::levels() as $lv)
                        <option value="{{ $lv }}" {{ request('level') == $lv ? 'selected' : '' }}>{{ $lv }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Tahun</label>
                    <input type="text" name="year" class="form-control" placeholder="2024" value="{{ request('year') }}">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                        <a href="{{ route('reports.achievements') }}" class="btn btn-secondary">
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
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Total Prestasi</h6>
                    <h3 class="fw-bold mb-0">{{ $achievements->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Siswa Berprestasi</h6>
                    <h3 class="fw-bold mb-0">{{ $achievements->pluck('student_id')->unique()->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Juara 1</h6>
                    <h3 class="fw-bold mb-0">{{ $achievements->where('rank', 'Juara 1')->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 mb-2">Export PDF</h6>
                        <form method="GET" action="{{ route('reports.achievements.export') }}">
                            <input type="hidden" name="category" value="{{ request('category') }}">
                            <input type="hidden" name="level" value="{{ request('level') }}">
                            <input type="hidden" name="year" value="{{ request('year') }}">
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

    <!-- Tabel Data Prestasi -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="bi bi-table me-2"></i> Data Prestasi
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Nama Siswa</th>
                            <th width="20%">Prestasi</th>
                            <th width="12%">Kategori</th>
                            <th width="12%">Level</th>
                            <th width="10%">Peringkat</th>
                            <th width="10%">Tahun</th>
                            <th width="10%">Tanggal</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($achievements as $index => $achievement)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $achievement->student->name }}</strong><br>
                                <small class="text-muted">{{ $achievement->student->nis }}</small>
                            </td>
                            <td>{{ $achievement->title }}</td>
                            <td>
                                <span class="badge 
                                    @if($achievement->category == 'Akademik') bg-primary
                                    @elseif($achievement->category == 'Olahraga') bg-danger
                                    @elseif($achievement->category == 'Seni') bg-warning
                                    @else bg-info
                                    @endif">
                                    {{ $achievement->category }}
                                </span>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($achievement->level == 'Internasional') bg-danger
                                    @elseif($achievement->level == 'Nasional') bg-primary
                                    @elseif($achievement->level == 'Provinsi') bg-info
                                    @else bg-secondary
                                    @endif">
                                    {{ $achievement->level }}
                                </span>
                            </td>
                            <td>
                                <span class="badge 
                                    @if(str_contains($achievement->rank, 'Juara 1')) bg-warning
                                    @elseif(str_contains($achievement->rank, 'Juara 2')) bg-secondary
                                    @elseif(str_contains($achievement->rank, 'Juara 3')) bg-success
                                    @else bg-light text-dark
                                    @endif">
                                    {{ $achievement->rank }}
                                </span>
                            </td>
                            <td>{{ $achievement->year }}</td>
                            <td>{{ $achievement->date ? $achievement->date->format('d/m/Y') : '-' }}</td>
                            <td>
                                <a href="{{ route('achievements.show', $achievement) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                Tidak ada data prestasi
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
