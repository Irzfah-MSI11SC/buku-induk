@extends('layouts.app')

@section('title', 'Dashboard - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">📊 Dashboard</h2>
            <p class="text-muted mb-0">Selamat datang di Buku Induk Sekolah Digital</p>
        </div>
        <div class="text-end">
            <p class="mb-0 text-muted small">👤 {{ Auth::user()->name }}</p>
            <p class="mb-0 text-muted small">📅 {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}</p>
            
            <!-- Tombol Logout Tambahan (Opsional) -->
            <button type="button" class="btn btn-sm btn-outline-danger mt-2" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">Total Siswa</h6>
                            <h2 class="fw-bold mb-0">{{ $totalStudents }}</h2>
                        </div>
                        <div>
                            <i class="bi bi-people-fill" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100"
                style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">Siswa Laki-laki</h6>
                            <h2 class="fw-bold mb-0">{{ $maleStudents }}</h2>
                        </div>
                        <div>
                            <i class="bi bi-gender-male" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100"
                style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">Siswa Perempuan</h6>
                            <h2 class="fw-bold mb-0">{{ $femaleStudents }}</h2>
                        </div>
                        <div>
                            <i class="bi bi-gender-female" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">Data Baru Hari Ini</h6>
                            <h2 class="fw-bold mb-0">{{ $todayStudents }}</h2>
                        </div>
                        <div>
                            <i class="bi bi-calendar-check" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">
                        <i class="bi bi-lightning-fill text-warning me-2"></i> Aksi Cepat
                    </h5>
                    <div class="d-grid gap-2">
                        <a href="{{ route('students.create') }}" class="btn btn-primary text-start">
                            <i class="bi bi-plus-circle me-2"></i> Tambah Data Siswa Baru
                        </a>
                        <a href="{{ route('students.index') }}" class="btn btn-outline-primary text-start">
                            <i class="bi bi-table me-2"></i> Lihat Semua Data Siswa
                        </a>
                        <a href="{{ route('students.export.excel') }}" class="btn btn-outline-secondary text-start">
                            <i class="bi bi-download me-2"></i> Export Data ke Excel
                        </a>

                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">
                        <i class="bi bi-clock-history text-info me-2"></i> Aktivitas Terakhir
                    </h5>
                    <div class="list-group list-group-flush">
                        @forelse($recentStudents as $student)
                        <div class="list-group-item px-0 py-2 border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">{{ $student->name }}</h6>
                                    <small class="text-muted">NIS: {{ $student->nis }}</small>
                                </div>
                                <small class="text-muted">{{ $student->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        @empty
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Belum ada data siswa. Klik tombol "Tambah Data Siswa Baru" untuk memulai.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
