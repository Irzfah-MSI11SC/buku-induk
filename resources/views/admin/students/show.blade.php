@extends('layouts.app')

@section('title', 'Detail Siswa - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">👤 Profil Siswa</h2>
            <p class="text-muted mb-0">Detail biodata lengkap siswa</p>
        </div>
        <div>
            <a href="{{ route('students.edit', $student) }}" class="btn btn-warning me-2">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Biodata Utama -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <!-- Avatar -->
                    <div class="mb-3">
                        <div class="mb-3">
                        @if($student->photo)
                            <img src="{{ Storage::url($student->photo) }}"
                                class="rounded-circle shadow"
                                width="150"
                                height="150"
                                style="object-fit: cover;"
                                alt="Foto {{ $student->name }}">
                        @else
                            <img src="{{ asset('img/default-user.png') }}"
                                class="rounded-circle shadow"
                                width="150"
                                height="150"
                                style="object-fit: cover;"
                                alt="Foto default">
                        @endif
                    </div>
                    

                    </div>
                    
                    <h4 class="fw-bold mb-1">{{ $student->name }}</h4>
                    <p class="text-muted mb-2">{{ $student->nickname ? "($student->nickname)" : '' }}</p>
                    
                    <div class="mb-3">
                        @if($student->gender == 'L')
                            <span class="badge bg-primary">
                                <i class="bi bi-gender-male me-1"></i> Laki-laki
                            </span>
                        @else
                            <span class="badge bg-danger">
                                <i class="bi bi-gender-female me-1"></i> Perempuan
                            </span>
                        @endif
                    </div>

                    <div class="border-top pt-3">
                        <div class="row text-center">
                            <div class="col-6 border-end">
                                <h5 class="fw-bold mb-0">{{ $student->nis }}</h5>
                                <small class="text-muted">NIS</small>
                            </div>
                            <div class="col-6">
                                <h5 class="fw-bold mb-0">{{ $student->nisn ?? '-' }}</h5>
                                <small class="text-muted">NISN</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Pribadi -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-person-vcard me-2"></i> Data Pribadi
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Tempat, Tanggal Lahir</label>
                            <p class="fw-semibold mb-0">
                                {{ $student->birth_place ?? '-' }}, 
                                {{ $student->birth_date ? $student->birth_date->format('d F Y') : '-' }}
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Usia</label>
                            <p class="fw-semibold mb-0">
                                @if($student->birth_date)
                                    {{ $student->birth_date->age }} Tahun
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Agama</label>
                            <p class="fw-semibold mb-0">{{ $student->agama ?? '-' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Golongan Darah</label>
                            <p class="fw-semibold mb-0">
                                @if($student->blood_type)
                                    <span class="badge bg-danger">{{ $student->blood_type }}</span>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Anak Ke / Jumlah Saudara</label>
                            <p class="fw-semibold mb-0">
                                {{ $student->child_order ?? '-' }} dari {{ $student->siblings_count ?? '-' }} bersaudara
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Kelas</label>
                            <p class="fw-semibold mb-0">
                                @if($student->class)
                                    <span class="badge bg-info">{{ $student->class }}</span>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="text-muted small">Alamat Lengkap</label>
                            <p class="fw-semibold mb-0">{{ $student->address ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Orang Tua -->
        @php
            $father = $student->guardians->where('type', 'ayah')->first();
            $mother = $student->guardians->where('type', 'ibu')->first();
        @endphp

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-gender-male me-2"></i> Data Ayah
                    </h5>
                </div>
                <div class="card-body">
                    @if($father)
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td width="40%" class="text-muted">Nama Lengkap</td>
                                <td class="fw-semibold">{{ $father->name }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Usia</td>
                                <td class="fw-semibold">{{ $father->age ?? '-' }} Tahun</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Pendidikan</td>
                                <td class="fw-semibold">{{ $father->education ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Pekerjaan</td>
                                <td class="fw-semibold">{{ $father->job ?? '-' }}</td>
                            </tr>
                        </table>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-inbox display-4"></i>
                            <p class="mt-2 mb-0">Data ayah belum diisi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-gender-female me-2"></i> Data Ibu
                    </h5>
                </div>
                <div class="card-body">
                    @if($mother)
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td width="40%" class="text-muted">Nama Lengkap</td>
                                <td class="fw-semibold">{{ $mother->name }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Usia</td>
                                <td class="fw-semibold">{{ $mother->age ?? '-' }} Tahun</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Pendidikan</td>
                                <td class="fw-semibold">{{ $mother->education ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Pekerjaan</td>
                                <td class="fw-semibold">{{ $mother->job ?? '-' }}</td>
                            </tr>
                        </table>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-inbox display-4"></i>
                            <p class="mt-2 mb-0">Data ibu belum diisi</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Data Wali (jika ada) -->
        @if($student->guardian_name)
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-person-check me-2"></i> Data Wali
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="text-muted small">Nama Wali</label>
                            <p class="fw-semibold mb-0">{{ $student->guardian_name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small">No. Telepon</label>
                            <p class="fw-semibold mb-0">
                                @if($student->guardian_phone)
                                    <a href="tel:{{ $student->guardian_phone }}" class="text-decoration-none">
                                        <i class="bi bi-telephone me-1"></i> {{ $student->guardian_phone }}
                                    </a>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Riwayat Nilai -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-bar-chart-fill me-2"></i> Riwayat Nilai
                    </h5>
                </div>
                <div class="card-body">
                     @if($student->grades && $student->grades->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Mata Pelajaran</th>
                                        <th>Semester</th>
                                        <th>Nilai</th>
                                        <th>Predikat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($student->grades->take(5) as $grade)
                                    <tr>
                                        <td>{{ $grade->mata_pelajaran }}</td>
                                        <td><span class="badge bg-info">{{ $grade->semester }}</span></td>
                                        <td><strong>{{ number_format($grade->nilai_akhir, 2) }}</strong></td>
                                        <td>
                                            <span class="badge 
                                                @if($grade->predikat == 'A') bg-success
                                                @elseif($grade->predikat == 'B') bg-primary
                                                @elseif($grade->predikat == 'C') bg-warning
                                                @else bg-danger
                                                @endif">
                                                {{ $grade->predikat }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-2">
                            <a href="{{ route('grades.index') }}?search={{ $student->nis }}" class="btn btn-sm btn-outline-primary">
                                Lihat Semua Nilai
                            </a>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-inbox display-4"></i>
                            <p class="mt-2 mb-0">Belum ada data nilai</p>
                            <a href="{{ route('grades.create') }}" class="btn btn-sm btn-primary mt-2">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Nilai
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Prestasi -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #FA8BFF 0%, #2BD2FF 90%, #2BFF88 100%); color: white;">
                    <h5 class="mb-0">
                        <i class="bi bi-trophy-fill me-2"></i> Prestasi
                    </h5>
                </div>
                <div class="card-body">
                    @if($student->achievements && $student->achievements->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($student->achievements->take(5) as $achievement)
                            <div class="list-group-item px-0 border-0 border-bottom">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">{{ $achievement->title }}</h6>
                                        <small class="text-muted">{{ $achievement->level }} - {{ $achievement->rank }}</small>
                                    </div>
                                    <span class="badge bg-warning">{{ $achievement->year }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="text-center mt-2">
                            <a href="{{ route('achievements.index') }}?student_id={{ $student->id }}" class="btn btn-sm btn-outline-primary">
                                Lihat Semua Prestasi
                            </a>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-inbox display-4"></i>
                            <p class="mt-2 mb-0">Belum ada data prestasi</p>
                            <a href="{{ route('achievements.create') }}" class="btn btn-sm btn-primary mt-2">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Prestasi
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Metadata -->
        <div class="col-md-12">
            <div class="card border-0 bg-light">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bi bi-calendar-plus me-1"></i> 
                                Data Ditambahkan: {{ $student->created_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="bi bi-calendar-check me-1"></i> 
                                Terakhir Update: {{ $student->updated_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="col-md-12">
            <div class="d-flex gap-2">
                <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">
                    <i class="bi bi-pencil me-1"></i> Edit Data
                </a>
                <a href="#" class="btn btn-info">
                    <i class="bi bi-printer me-1"></i> Cetak Biodata
                </a>
                <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini? Semua data terkait (nilai, prestasi) juga akan terhapus!')">
                        <i class="bi bi-trash me-1"></i> Hapus Data
                    </button>
                </form>
                <a href="{{ route('students.index') }}" class="btn btn-secondary ms-auto">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
