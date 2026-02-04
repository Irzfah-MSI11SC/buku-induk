@extends('layouts.app')

@section('title', 'Data Kesehatan Siswa - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">🏥 Data Kesehatan Siswa</h2>
            <p class="text-muted mb-0">Manajemen catatan kesehatan & medis siswa</p>
        </div>
        <a href="{{ route('health.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Tambah Data Kesehatan
        </a>
    </div>

    <!-- Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('health.index') }}" class="row g-3">
                <div class="col-md-10">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama siswa atau NIS..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Total Data</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\HealthRecord::count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Golongan Darah A</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\HealthRecord::where('blood_type', 'A')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Golongan Darah B</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\HealthRecord::where('blood_type', 'B')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Golongan Darah O</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\HealthRecord::where('blood_type', 'O')->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">NIS</th>
                    <th width="20%">Nama Siswa</th>
                    <th width="10%">Gol. Darah</th>
                    <th width="10%">TB (cm)</th>
                    <th width="10%">BB (kg)</th>
                    <th width="10%">BMI</th>
                    <th width="10%">Kontak Darurat</th>
                    <th width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($healthRecords as $index => $health)
                <tr>
                    <td>{{ $healthRecords->firstItem() + $index }}</td>
                    <td>{{ $health->student->nis }}</td>
                    <td><strong>{{ $health->student->name }}</strong></td>
                    <td>
                        @if($health->blood_type)
                            <span class="badge 
                                @if($health->blood_type == 'A') bg-danger
                                @elseif($health->blood_type == 'B') bg-primary
                                @elseif($health->blood_type == 'AB') bg-warning
                                @else bg-success
                                @endif">
                                {{ $health->blood_type }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $health->height ?? '-' }}</td>
                    <td>{{ $health->weight ?? '-' }}</td>
                    <td>
                        @if($health->bmi)
                            <span class="badge 
                                @if($health->bmi_status == 'Normal') bg-success
                                @elseif($health->bmi_status == 'Underweight') bg-warning
                                @else bg-danger
                                @endif">
                                {{ $health->bmi }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $health->emergency_phone ?? '-' }}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('health.show', $health) }}" class="btn btn-sm btn-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('health.edit', $health) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('health.destroy', $health) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data kesehatan ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <i class="bi bi-heart-pulse display-4 text-muted"></i>
                        <p class="text-muted mt-2">Belum ada data kesehatan</p>
                        <a href="{{ route('health.create') }}" class="btn btn-primary mt-2">
                            <i class="bi bi-plus-circle me-2"></i> Tambah Data Pertama
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $healthRecords->links() }}
    </div>
</div>
@endsection
