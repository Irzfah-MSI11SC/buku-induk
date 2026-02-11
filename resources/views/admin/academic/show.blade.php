@extends('layouts.app')

@section('title', 'Perkembangan Akademik Siswa')

@section('content')
<div class="content-card">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">📈 Perkembangan Akademik Siswa</h3>
            <p class="text-muted mb-0">
                Detail nilai akademik per semester
            </p>
        </div>
        <a href="{{ route('academic.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- Identitas Siswa --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted">Nama Siswa</small>
                    <h6 class="fw-bold mb-0">{{ $academic->student->name }}</h6>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">NIS</small>
                    <h6 class="fw-bold mb-0">{{ $academic->student->nis }}</h6>
                </div>
                <div class="col-md-2">
                    <small class="text-muted">Semester</small>
                    <h6 class="fw-bold mb-0">{{ $academic->semester }}</h6>
                </div>
                <div class="col-md-2">
                    <small class="text-muted">Tahun</small>
                    <h6 class="fw-bold mb-0">{{ $academic->year }}</h6>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Nilai --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">📚 Nilai Mata Pelajaran</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th width="25%" class="text-center">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($academic->subjects_scores as $mapel => $nilai)
                            <tr>
                                <td>{{ $mapel }}</td>
                                <td class="text-center">
                                    <strong>{{ $nilai }}</strong>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- Ringkasan --}}
    @php
        $avg = $academic->average;
        $grade = $avg >= 90 ? 'A' :
                 ($avg >= 80 ? 'B' :
                 ($avg >= 70 ? 'C' :
                 ($avg >= 60 ? 'D' : 'E')));
    @endphp

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-primary text-white">
                <div class="card-body text-center">
                    <small class="text-white-50">Rata-rata Nilai</small>
                    <h3 class="fw-bold mb-0">{{ number_format($academic->average, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm 
                {{ $grade == 'A' ? 'bg-success' :
                   ($grade == 'B' ? 'bg-primary' :
                   ($grade == 'C' ? 'bg-warning' :
                   ($grade == 'D' ? 'bg-danger' : 'bg-secondary'))) }}
                text-white">
                <div class="card-body text-center">
                    <small class="text-white-50">Grade / Predikat</small>
                    <h3 class="fw-bold mb-0">{{ $grade }}</h3>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
