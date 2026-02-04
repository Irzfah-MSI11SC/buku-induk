@extends('layouts.app')

@section('title', 'Laporan & Statistik - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="mb-4">
        <h2 class="fw-bold mb-1">📊 Laporan & Statistik</h2>
        <p class="text-muted mb-0">Dashboard analisis data siswa dan prestasi</p>
    </div>

    <!-- Statistik Utama -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-white-50 mb-2">Total Siswa</h6>
                            <h2 class="fw-bold mb-0">{{ $totalStudents }}</h2>
                        </div>
                        <i class="bi bi-people-fill" style="font-size: 3rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-white-50 mb-2">Laki-laki</h6>
                            <h2 class="fw-bold mb-0">{{ $maleStudents }}</h2>
                        </div>
                        <i class="bi bi-person" style="font-size: 3rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-white-50 mb-2">Perempuan</h6>
                            <h2 class="fw-bold mb-0">{{ $femaleStudents }}</h2>
                        </div>
                        <i class="bi bi-person-dress" style="font-size: 3rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="text-white-50 mb-2">Total Prestasi</h6>
                            <h2 class="fw-bold mb-0">{{ $totalAchievements }}</h2>
                        </div>
                        <i class="bi bi-trophy-fill" style="font-size: 3rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access Laporan -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-file-earmark-text me-2 text-primary"></i> Laporan Data Siswa
                    </h5>
                    <p class="text-muted mb-3">Lihat dan export data lengkap siswa dengan berbagai filter</p>
                    <a href="{{ route('reports.students') }}" class="btn btn-primary">
                        <i class="bi bi-eye me-2"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-trophy me-2 text-warning"></i> Laporan Prestasi
                    </h5>
                    <p class="text-muted mb-3">Lihat dan export data prestasi siswa berdasarkan kategori & level</p>
                    <a href="{{ route('reports.achievements') }}" class="btn btn-warning">
                        <i class="bi bi-eye me-2"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Statistik Agama -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-pie-chart-fill me-2 text-info"></i> Distribusi Agama
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Agama</th>
                                    <th class="text-end">Jumlah</th>
                                    <th class="text-end">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($religionStats as $stat)
                                <tr>
                                    <td>{{ $stat->religion }}</td>
                                    <td class="text-end fw-semibold">{{ $stat->count }}</td>
                                    <td class="text-end">
                                        <span class="badge bg-info">
                                            {{ $totalStudents > 0 ? round(($stat->count / $totalStudents) * 100, 1) : 0 }}%
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Prestasi per Kategori -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-bar-chart-fill me-2 text-success"></i> Prestasi per Kategori
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th class="text-end">Jumlah</th>
                                    <th class="text-end">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($achievementsByCategory as $cat)
                                <tr>
                                    <td>
                                        <span class="badge 
                                            @if($cat->category == 'Akademik') bg-primary
                                            @elseif($cat->category == 'Olahraga') bg-danger
                                            @elseif($cat->category == 'Seni') bg-warning
                                            @else bg-info
                                            @endif">
                                            {{ $cat->category }}
                                        </span>
                                    </td>
                                    <td class="text-end fw-semibold">{{ $cat->count }}</td>
                                    <td class="text-end">
                                        <span class="badge bg-success">
                                            {{ $totalAchievements > 0 ? round(($cat->count / $totalAchievements) * 100, 1) : 0 }}%
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Prestasi per Level -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-ladder me-2 text-danger"></i> Prestasi per Level
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Level</th>
                                    <th class="text-end">Jumlah</th>
                                    <th class="text-end">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($achievementsByLevel as $level)
                                <tr>
                                    <td>
                                        <span class="badge 
                                            @if($level->level == 'Internasional') bg-danger
                                            @elseif($level->level == 'Nasional') bg-primary
                                            @elseif($level->level == 'Provinsi') bg-info
                                            @else bg-secondary
                                            @endif">
                                            {{ $level->level }}
                                        </span>
                                    </td>
                                    <td class="text-end fw-semibold">{{ $level->count }}</td>
                                    <td class="text-end">
                                        <span class="badge bg-success">
                                            {{ $totalAchievements > 0 ? round(($level->count / $totalAchievements) * 100, 1) : 0 }}%
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top 10 Siswa Berprestasi -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-star-fill me-2 text-warning"></i> Top 10 Siswa Berprestasi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th width="10%">Rank</th>
                                    <th>Nama Siswa</th>
                                    <th class="text-end">Prestasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topStudents as $index => $student)
                                <tr>
                                    <td>
                                        @if($index == 0)
                                            <span class="badge bg-warning">🥇 #1</span>
                                        @elseif($index == 1)
                                            <span class="badge bg-secondary">🥈 #2</span>
                                        @elseif($index == 2)
                                            <span class="badge bg-success">🥉 #3</span>
                                        @else
                                            <span class="badge bg-light text-dark">#{{ $index + 1 }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $student->name }}</strong><br>
                                        <small class="text-muted">{{ $student->nis }}</small>
                                    </td>
                                    <td class="text-end">
                                        <span class="badge bg-primary">{{ $student->achievements_count }} prestasi</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Prestasi Terbaru -->
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history me-2 text-primary"></i> Prestasi Terbaru
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Nama Siswa</th>
                                    <th>Prestasi</th>
                                    <th>Kategori</th>
                                    <th>Level</th>
                                    <th>Peringkat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentAchievements as $achievement)
                                <tr>
                                    <td>{{ $achievement->date ? $achievement->date->format('d/m/Y') : '-' }}</td>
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
                                    <td>
                                        <a href="{{ route('achievements.show', $achievement) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Belum ada data prestasi
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
