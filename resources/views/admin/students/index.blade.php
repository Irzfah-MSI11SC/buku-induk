@extends('layouts.app')

@section('title', 'Data Siswa - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">👥 Data Siswa</h2>
            <p class="text-muted mb-0">Manajemen biodata lengkap siswa</p>
        </div>
        <a href="{{ route('students.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Tambah Siswa
        </a>
    </div>

    <!-- Filter & Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('students.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="class" class="form-control" placeholder="Contoh: X IPA 1" value="{{ request('class') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="gender" class="form-select">
                        <option value="">-- Semua --</option>
                        <option value="L" {{ request('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ request('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Cari Siswa</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama atau NIS..." value="{{ request('search') }}">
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

    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Total Siswa</h6>
                    <h3 class="fw-bold mb-0">{{ $students->total() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm"
                style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Laki-laki</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Student::where('gender', 'L')->count() }}</h3>
                </div>
            </div>
        </div>

       <div class="col-md-4">
            <div class="card border-0 shadow-sm"
                style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Perempuan</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\Student::where('gender', 'P')->count() }}</h3>
                </div>
            </div>
        </div>
>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
            <tr>
                <th width="5%">No</th>
                <th width="8%">Foto</th>
                <th width="10%">NIS</th>
                <th width="10%">NISN</th>
                <th width="20%">Nama Lengkap</th>
                <th width="10%">Jenis Kelamin</th>
                <th width="10%">Kelas</th>
                <th width="10%">Tanggal Lahir</th>
                <th width="17%">Aksi</th>
            </tr>
        </thead>

            <tbody>
                @forelse($students as $index => $student)
                <tr>
                    <td>{{ $students->firstItem() + $index }}</td>
                    <td class="text-center">
                        @if($student->photo)
                            <img src="{{ asset('storage/'.$student->photo) }}"
                                class="rounded-circle border"
                                width="45"
                                height="45"
                                style="object-fit: cover;">
                        @else
                            <img src="{{ asset('img/default-user.png') }}"
                                class="rounded-circle border"
                                width="45"
                                height="45"
                                style="object-fit: cover;">
                        @endif
                    </td>
                    <td><strong>{{ $student->nis }}</strong></td>
                    <td>{{ $student->nisn ?? '-' }}</td>
                    <td>{{ $student->name }}</td>
                    <td>
                        @if($student->gender == 'L')
                            <span class="badge bg-primary">
                                <i class="bi bi-gender-male me-1"></i> Laki-laki
                            </span>
                        @else
                            <span class="badge bg-danger">
                                <i class="bi bi-gender-female me-1"></i> Perempuan
                            </span>
                        @endif
                    </td>
                    <td>{{ $student->class ?? '-' }}</td>
                    <td>{{ $student->birth_date ? $student->birth_date->format('d/m/Y') : '-' }}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data siswa ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <i class="bi bi-inbox display-4 text-muted"></i>
                        <p class="text-muted mt-2">Belum ada data siswa</p>
                        <a href="{{ route('students.create') }}" class="btn btn-primary mt-2">
                            <i class="bi bi-plus-circle me-2"></i> Tambah Siswa Pertama
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $students->links() }}
    </div>
</div>

@endsection
