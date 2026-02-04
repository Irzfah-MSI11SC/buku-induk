@extends('layouts.app')

@section('title', 'Kelola Prestasi - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">🏆 Kelola Prestasi</h2>
            <p class="text-muted mb-0">Manajemen pencapaian & penghargaan siswa</p>
        </div>
        <a href="{{ route('achievements.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Tambah Prestasi
        </a>
    </div>

    <!-- Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('achievements.index') }}" class="row g-3">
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
                <div class="col-md-2">
                    <label class="form-label">Tahun</label>
                    <input type="text" name="year" class="form-control" placeholder="2024" value="{{ request('year') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Cari</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama siswa atau prestasi..." value="{{ request('search') }}">
                </div>
                <div class="col-md-1">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Total Prestasi</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Achievement::count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Akademik</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Achievement::where('category', 'Akademik')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Olahraga</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Achievement::where('category', 'Olahraga')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Seni</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Achievement::where('category', 'Seni')->count() }}</h3>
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
                    <th width="20%">Prestasi</th>
                    <th width="12%">Kategori</th>
                    <th width="12%">Level</th>
                    <th width="10%">Peringkat</th>
                    <th width="8%">Tahun</th>
                    <th width="8%">Sertifikat</th>
                    <th width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($achievements as $index => $achievement)
                <tr>
                    <td>{{ $achievements->firstItem() + $index }}</td>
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
                    <td>
                        @if($achievement->certificate)
                            <a href="{{ Storage::url($achievement->certificate) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </a>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('achievements.show', $achievement) }}" class="btn btn-sm btn-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('achievements.edit', $achievement) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('achievements.destroy', $achievement) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus prestasi ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <i class="bi bi-trophy display-4 text-muted"></i>
                        <p class="text-muted mt-2">Belum ada data prestasi</p>
                        <a href="{{ route('achievements.create') }}" class="btn btn-primary mt-2">
                            <i class="bi bi-plus-circle me-2"></i> Tambah Prestasi Pertama
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $achievements->links() }}
    </div>
</div>
@endsection
