@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="content-card">

    <h4 class="mb-4">
        <i class="bi bi-gear-fill me-2"></i> Pengaturan Sistem
    </h4>

    <!-- Tabs -->
    <ul class="nav nav-pills mb-4" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#appearance">
                <i class="bi bi-palette me-1"></i> Tampilan
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#school">
                <i class="bi bi-building me-1"></i> Identitas Sekolah
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#backup">
                <i class="bi bi-hdd-stack me-1"></i> Backup & Arsip
            </button>
        </li>
    </ul>

    <div class="tab-content">

        <!-- ================= TAB TAMPILAN ================= -->
        <div class="tab-pane fade show active" id="appearance">
            <form method="POST" action="{{ route('settings.appearance') }}">
                @csrf
                @method('PUT')

                    <label class="form-label">Tema</label>
                        <select name="theme" class="form-select">
                            <option value="light" {{ ($settings['theme'] ?? 'light') == 'light' ? 'selected' : '' }}>
                                Light
                            </option>
                            <option value="dark" {{ ($settings['theme'] ?? 'light') == 'dark' ? 'selected' : '' }}>
                                Dark
                            </option>
                        </select>
                        
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jumlah Data per Halaman</label>
                        <select name="per_page" class="form-select">
                            @foreach([10,25,50] as $value)
                                <option value="{{ $value }}" {{ ($settings['per_page'] ?? 20) == $value ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Pencarian Default</label>
                        <select name="default_search" class="form-select">
                            <option value="name" {{ ($settings['default_search'] ?? 'name') === 'name' ? 'selected' : '' }}>
                                Nama
                            </option>

                            <option value="nis" {{ ($settings['default_search'] ?? 'name') === 'nis' ? 'selected' : '' }}>
                                NIS
                            </option>

                            <option value="nisn" {{ ($settings['default_search'] ?? 'name') === 'nisn' ? 'selected' : '' }}>
                                NISN
                            </option>
                        </select>
                    </div>
                </div>

                <button class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Tampilan
                </button>
            </form>
        </div>

        <!-- ================= TAB IDENTITAS SEKOLAH ================= -->
        <div class="tab-pane fade" id="school">
            <form method="POST" action="{{ route('settings.school') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Sekolah</label>
                    <input type="text" name="school_name" class="form-control"
                        value="{{ $school->school_name ?? '' }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat Sekolah</label>
                    <textarea name="school_address" class="form-control" rows="3">{{ $school->school_address ?? '' }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">No. Telepon</label>
                        <input type="text" name="school_phone" class="form-control"
                            value="{{ $school->school_phone ?? '' }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">NPSN</label>
                        <input type="text" name="npsn" class="form-control"
                            value="{{ $school->npsn ?? '' }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tahun Ajaran</label>
                        <input type="text" name="academic_year" class="form-control"
                            placeholder="2024 / 2025"
                            value="{{ $school->academic_year ?? '' }}">
                    </div>
                </div>

                <button class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Identitas
                </button>
            </form>
        </div>

        <!-- ================= TAB BACKUP ================= -->
        <div class="tab-pane fade" id="backup">
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-1"></i>
                Fitur backup digunakan untuk menyimpan data siswa sebagai arsip.
            </div>

            <a href="#" class="btn btn-outline-primary mb-2">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>

            <a href="#" class="btn btn-outline-danger mb-2">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>

            <p class="text-muted mt-3">
                * Fitur backup bersifat manual dan hanya dapat diakses oleh Staff TU.
            </p>
        </div>

    </div>
</div>
@endsection
