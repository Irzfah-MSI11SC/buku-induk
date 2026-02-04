@extends('layouts.app')

@section('title', 'Data Wali/Orang Tua - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">👨‍👩‍👧 Data Wali/Orang Tua</h2>
            <p class="text-muted mb-0">Manajemen data orang tua & wali siswa</p>
        </div>
        <a href="{{ route('guardians.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Tambah Data Wali
        </a>
    </div>

    <!-- Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('guardians.index') }}" class="row g-3">
                <div class="col-md-10">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama siswa, orang tua, atau wali..." value="{{ request('search') }}">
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
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Total Data</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Guardian::count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Data Lengkap</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Guardian::whereNotNull('father_name')->whereNotNull('mother_name')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Ada Wali</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Guardian::whereNotNull('guardian_name')->count() }}</h3>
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
                    <th width="15%">Nama Siswa</th>
                    <th width="15%">Nama Ayah</th>
                    <th width="12%">Telp. Ayah</th>
                    <th width="15%">Nama Ibu</th>
                    <th width="12%">Telp. Ibu</th>
                    <th width="12%">Wali</th>
                    <th width="14%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guardians as $index => $guardian)
                <tr>
                    <td>{{ $guardians->firstItem() + $index }}</td>
                    <td>
                        <strong>{{ $guardian->student->name }}</strong><br>
                        <small class="text-muted">{{ $guardian->student->nis }}</small>
                    </td>
                    <td>{{ $guardian->father_name ?? '-' }}</td>
                    <td>
                        @if($guardian->father_phone)
                            <a href="tel:{{ $guardian->father_phone }}" class="text-decoration-none">
                                <i class="bi bi-telephone"></i> {{ $guardian->father_phone }}
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $guardian->mother_name ?? '-' }}</td>
                    <td>
                        @if($guardian->mother_phone)
                            <a href="tel:{{ $guardian->mother_phone }}" class="text-decoration-none">
                                <i class="bi bi-telephone"></i> {{ $guardian->mother_phone }}
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($guardian->guardian_name)
                            <span class="badge bg-info">{{ $guardian->guardian_name }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('guardians.show', $guardian) }}" class="btn btn-sm btn-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('guardians.edit', $guardian) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('guardians.destroy', $guardian) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data wali ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <i class="bi bi-people display-4 text-muted"></i>
                        <p class="text-muted mt-2">Belum ada data wali/orang tua</p>
                        <a href="{{ route('guardians.create') }}" class="btn btn-primary mt-2">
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
        {{ $guardians->links() }}
    </div>
</div>
@endsection
