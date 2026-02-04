@extends('layouts.app')

@section('title', 'Data Nilai Akademik - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">📚 Data Nilai Akademik</h2>
            <p class="text-muted mb-0">Manajemen catatan nilai siswa per semester</p>
        </div>
        <a href="{{ route('academic.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Tambah Nilai
        </a>
    </div>

    <!-- Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('academic.index') }}" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Semester</label>
                    <select name="semester" class="form-select">
                        <option value="">-- Semua --</option>
                        @foreach(\App\Models\AcademicRecord::semesters() as $sem)
                        <option value="{{ $sem }}" {{ request('semester') == $sem ? 'selected' : '' }}>{{ $sem }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Tahun Ajaran</label>
                    <input type="text" name="academic_year" class="form-control" placeholder="2023/2024" value="{{ request('academic_year') }}">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Mata Pelajaran</label>
                    <select name="subject" class="form-select">
                        <option value="">-- Semua --</option>
                        @foreach(\App\Models\AcademicRecord::subjects() as $subj)
                        <option value="{{ $subj }}" {{ request('subject') == $subj ? 'selected' : '' }}>{{ $subj }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Cari Siswa</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama atau NIS..." value="{{ request('search') }}">
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="bi bi-search"></i>
                        </button>
                        <a href="{{ route('academic.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Total Data Nilai</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\AcademicRecord::count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Rata-rata Nilai</h6>
                    <h3 class="fw-bold mb-0">{{ number_format(\App\Models\AcademicRecord::avg('score'), 2) }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Grade A</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\AcademicRecord::where('grade', 'A')->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="card-body text-white">
                    <h6 class="text-white-50 mb-2">Siswa Aktif</h6>
                    <h3 class="fw-bold mb-0">{{ \App\Models\AcademicRecord::distinct('student_id')->count() }}</h3>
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
                    <th width="12%">NIS</th>
                    <th width="18%">Nama Siswa</th>
                    <th width="12%">Semester</th>
                    <th width="10%">Tahun Ajaran</th>
                    <th width="18%">Mata Pelajaran</th>
                    <th width="8%">Nilai</th>
                    <th width="7%">Grade</th>
                    <th width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $index => $record)
                <tr>
                    <td>{{ $records->firstItem() + $index }}</td>
                    <td>{{ $record->student->nis }}</td>
                    <td><strong>{{ $record->student->name }}</strong></td>
                    <td>{{ $record->semester }}</td>
                    <td>{{ $record->academic_year }}</td>
                    <td>{{ $record->subject }}</td>
                    <td>
                        @if($record->score)
                            <strong>{{ $record->score }}</strong>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($record->grade)
                            <span class="badge 
                                @if($record->grade == 'A') bg-success
                                @elseif($record->grade == 'B') bg-primary
                                @elseif($record->grade == 'C') bg-warning
                                @elseif($record->grade == 'D') bg-danger
                                @else bg-secondary
                                @endif"
                                style="font-size: 1rem; padding: 5px 12px;">
                                {{ $record->grade }}
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('academic.show', $record) }}" class="btn btn-sm btn-info" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('academic.edit', $record) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('academic.destroy', $record) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus nilai ini?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-4">
                        <i class="bi bi-journal-text display-4 text-muted"></i>
                        <p class="text-muted mt-2">Belum ada data nilai akademik</p>
                        <a href="{{ route('academic.create') }}" class="btn btn-primary mt-2">
                            <i class="bi bi-plus-circle me-2"></i> Tambah Nilai Pertama
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $records->links() }}
    </div>
</div>
@endsection
