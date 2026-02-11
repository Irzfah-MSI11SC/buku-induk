@extends('layouts.app')

@section('title', 'Edit Siswa - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">✏️ Edit Data Siswa</h2>
            <p class="text-muted mb-0">{{ $student->name }} ({{ $student->nis }})</p>
        </div>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        
        <!-- Section 1: Biodata Siswa -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="mb-0">
                    <span class="badge bg-white text-primary me-2">1</span>
                    Biodata Siswa
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">NIS <span class="text-danger">*</span></label>
                        <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis', $student->nis) }}" required>
                        @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NISN</label>
                        <input type="text" name="nisn" class="form-control @error('nisn') is-invalid @enderror" value="{{ old('nisn', $student->nisn) }}">
                        @error('nisn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $student->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama Panggilan</label>
                        <input type="text" name="nickname" class="form-control" value="{{ old('nickname', $student->nickname) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="gender" class="form-select" required>
                            <option value="L" {{ $student->gender == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $student->gender == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="birth_place" class="form-control" value="{{ old('birth_place', $student->birth_place) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Agama</label>
                        <select name="agama" class="form-select">
                            <option value="">-- Pilih --</option>
                            @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                            <option value="{{ $agama }}" {{ $student->agama == $agama ? 'selected' : '' }}>{{ $agama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="class" class="form-control" value="{{ old('class', $student->class) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Anak Ke-</label>
                        <input type="number" name="child_order" class="form-control" value="{{ old('child_order', $student->child_order) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Jumlah Saudara</label>
                        <input type="number" name="siblings_count" class="form-control" value="{{ old('siblings_count', $student->siblings_count) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Golongan Darah</label>
                        <select name="blood_type" class="form-select">
                            <option value="">-- Pilih --</option>
                            @foreach(['A', 'B', 'AB', 'O'] as $blood)
                            <option value="{{ $blood }}" {{ $student->blood_type == $blood ? 'selected' : '' }}>{{ $blood }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="address" rows="3" class="form-control">{{ old('address', $student->address) }}</textarea>
                    </div>

                    <div class="col-md-12 text-center">
                    {{-- Preview Foto --}}
                    <img id="preview-photo"
                        src="{{ asset('img/default-user.png') }}"
                        class="rounded-circle border mb-3"
                        width="150"
                        height="150"
                        style="object-fit: cover;">

                    <label class="form-label d-block">Foto Siswa</label>
                    <input type="file"
                        name="photo"
                        class="form-control @error('photo') is-invalid @enderror"
                        accept="image/*"
                        onchange="previewImage(event)">
                    @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                </div>
            </div>
        </div>

        <!-- Section 2: Data Orang Tua -->
        @php
            $father = $student->guardians->where('type', 'ayah')->first();
            $mother = $student->guardians->where('type', 'ibu')->first();
        @endphp

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                <h5 class="mb-0">
                    <span class="badge bg-white text-success me-2">2</span>
                    Data Orang Tua
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <!-- Data Ayah -->
                    <div class="col-md-6">
                        <div class="p-3 border rounded" style="background: rgba(102, 126, 234, 0.05);">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-gender-male text-primary me-2"></i> Data Ayah
                            </h6>
                            <div class="mb-3">
                                <label class="form-label">Nama Ayah</label>
                                <input type="text" name="father_name" class="form-control" value="{{ old('father_name', $father?->name) }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Usia Ayah</label>
                                <input type="number" name="father_age" class="form-control" value="{{ old('father_age', $father?->age) }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pendidikan Ayah</label>
                                <input type="text" name="father_education" class="form-control" value="{{ old('father_education', $father?->education) }}">
                            </div>
                            <div class="mb-0">
                                <label class="form-label">Pekerjaan Ayah</label>
                                <input type="text" name="father_job" class="form-control" value="{{ old('father_job', $father?->job) }}">
                            </div>
                        </div>
                    </div>

                    <!-- Data Ibu -->
                    <div class="col-md-6">
                        <div class="p-3 border rounded" style="background: rgba(255, 84, 112, 0.05);">
                            <h6 class="fw-bold mb-3">
                                <i class="bi bi-gender-female text-danger me-2"></i> Data Ibu
                            </h6>
                            <div class="mb-3">
                                <label class="form-label">Nama Ibu</label>
                                <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name', $mother?->name) }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Usia Ibu</label>
                                <input type="number" name="mother_age" class="form-control" value="{{ old('mother_age', $mother?->age) }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pendidikan Ibu</label>
                                <input type="text" name="mother_education" class="form-control" value="{{ old('mother_education', $mother?->education) }}">
                            </div>
                            <div class="mb-0">
                                <label class="form-label">Pekerjaan Ibu</label>
                                <input type="text" name="mother_job" class="form-control" value="{{ old('mother_job', $mother?->job) }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Data Wali -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <span class="badge bg-secondary me-2">3</span>
                    Data Wali (Opsional)
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Wali</label>
                        <input type="text" name="guardian_name" class="form-control" value="{{ old('guardian_name', $student->guardian_name) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. Telepon Wali</label>
                        <input type="text" name="guardian_phone" class="form-control" value="{{ old('guardian_phone', $student->guardian_phone) }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save me-2"></i> Update Data Siswa
            </button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary btn-lg">
                Batal
            </a>
        </div>
    </form>
</div>
@push('scripts')
<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('preview-photo');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
        };

        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

@endsection
