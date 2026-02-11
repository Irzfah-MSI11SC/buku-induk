@extends('layouts.app')

@section('title', 'Data Nilai Akademik - Buku Induk Digital')

@section('content')
<div class="content-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">📚 Data Nilai Akademik</h2>
            <p class="text-muted mb-0">Rekap nilai akademik siswa per semester</p>
        </div>
        <a href="{{ route('academic.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i> Tambah Nilai
        </a>
    </div>

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body">
                    <h6 class="text-white-50">Total Data</h6>
                    <h3 class="fw-bold">{{ \App\Models\AcademicScore::count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <h6 class="text-white-50">Rata-rata Nilai</h6>
                    <h3 class="fw-bold">
                        {{ number_format(\App\Models\AcademicScore::avg('average'), 2) }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning text-white">
                <div class="card-body">
                    <h6 class="text-white-50">Grade A</h6>
                    <h3 class="fw-bold">
                        {{ \App\Models\AcademicScore::where('average', '>=', 90)->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body">
                    <h6 class="text-white-50">Siswa Dinilai</h6>
                    <h3 class="fw-bold">
                        {{ \App\Models\AcademicScore::distinct('student_id')->count('student_id') }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Semester</th>
                    <th>Tahun</th>
                    <th>Rata-rata</th>
                    <th>Grade</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

            @forelse($scores as $i => $score)
                <tr>
                    <td>{{ $scores->firstItem() + $i }}</td>
                    <td>{{ $score->student->nis }}</td>

                    {{-- Nama bisa klik ke detail --}}
                    <td>
                        <a href="{{ route('academic.show', $score->id) }}"
                           class="fw-semibold text-decoration-none">
                            {{ $score->student->name }}
                        </a>
                    </td>

                    <td>{{ $score->semester }}</td>
                    <td>{{ $score->year }}</td>

                    <td>
                        <strong>{{ number_format($score->average, 2) }}</strong>
                    </td>

                    {{-- Grade --}}
                    <td>
                        @php
                            $avg = $score->average;
                            $grade = $avg >= 90 ? 'A' :
                                     ($avg >= 80 ? 'B' :
                                     ($avg >= 70 ? 'C' :
                                     ($avg >= 60 ? 'D' : 'E')));
                        @endphp

                        <span class="badge 
                            {{ $grade == 'A' ? 'bg-success' :
                               ($grade == 'B' ? 'bg-primary' :
                               ($grade == 'C' ? 'bg-warning' :
                               ($grade == 'D' ? 'bg-danger' : 'bg-secondary'))) }}">
                            {{ $grade }}
                        </span>
                    </td>

                    {{-- Aksi --}}
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('academic.show', $score->id) }}"
                               class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="{{ route('academic.edit', $score) }}"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('academic.destroy', $score) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Hapus data ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        Belum ada data nilai akademik
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $scores->links() }}
    </div>

</div>
@endsection
