@extends('layouts.app')

@section('title', 'Ekstrakurikuler - Buku Induk Digital')

@section('content')
<div class="content-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">🎯 Ekstrakurikuler</h2>
            <p class="text-muted mb-0">Data kegiatan ekstrakurikuler siswa</p>
        </div>
        <a href="{{ route('extracurricular.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Tambah Kegiatan
        </a>

    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tahun</label>
                    <input type="text" name="year" class="form-control"
                           placeholder="2024" value="{{ request('year') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Cari</label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Nama siswa / kegiatan"
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm"
                 style="background: linear-gradient(135deg,#43cea2,#185a9d);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Total Kegiatan</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Extracurricular::count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm"
                 style="background: linear-gradient(135deg,#667eea,#764ba2);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Tahun Aktif</h6>
                    <h3 class="fw-bold mb-0">{{ date('Y') }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">Nama Siswa</th>
                    <th width="20%">Kegiatan</th>
                    <th width="15%">Posisi</th>
                    <th width="10%">Tahun</th>
                    <th width="15%">Prestasi</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($activities as $i => $act)
                <tr>
                    <td>{{ $activities->firstItem() + $i }}</td>
                    <td>
                        <strong>{{ $act->student->name }}</strong><br>
                        <small class="text-muted">{{ $act->student->nis }}</small>
                    </td>
                    <td>{{ $act->name }}</td>
                    <td>
                        <span class="badge bg-info">
                            {{ $act->position ?? 'Anggota' }}
                        </span>
                    </td>
                    <td>{{ $act->year }}</td>
                    <td>
                        @if($act->achievement)
                            <span class="badge bg-success">{{ $act->achievement }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group">
                        {{-- DETAIL --}}
                        <a href="{{ route('extracurricular.show', $act) }}"
                        class="btn btn-sm btn-info"
                        title="Detail">
                            <i class="bi bi-eye"></i>
                        </a>

                        {{-- EDIT --}}
                        <a href="{{ route('extracurricular.edit', $act) }}"
                        class="btn btn-sm btn-warning"
                        title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>

                        {{-- DELETE --}}
                        <form action="{{ route('extracurricular.destroy', $act) }}"
                            method="POST"
                            onsubmit="return confirm('Hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="bi bi-emoji-frown fs-1"></i>
                        <p class="mt-2">Belum ada data ekstrakurikuler</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $activities->links() }}
    </div>

</div>
@endsection
