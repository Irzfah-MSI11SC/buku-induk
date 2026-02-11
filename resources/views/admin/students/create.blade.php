@extends('layouts.app')

@section('title', 'Tambah Siswa - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">➕ Tambah Data Siswa</h2>
            <p class="text-muted mb-0">Isi biodata siswa lengkap</p>
        </div>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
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
                        <input type="text" name="nis" class="form-control @error('nis') is-invalid @enderror" value="{{ old('nis') }}" placeholder="3636.12.940" required>
                        @error('nis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NISN</label>
                        <input type="text" name="nisn" class="form-control @error('nisn') is-invalid @enderror" value="{{ old('nisn') }}" placeholder="0105190129">
                        @error('nisn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Nayla Zakirah" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nama Panggilan</label>
                        <input type="text" name="nickname" class="form-control @error('nickname') is-invalid @enderror" value="{{ old('nickname') }}" placeholder="Nayla">
                        @error('nickname')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="birth_place" class="form-control @error('birth_place') is-invalid @enderror" value="{{ old('birth_place') }}" placeholder="Bandung">
                        @error('birth_place')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="birth_date" class="form-control @error('birth_date') is-invalid @enderror" value="{{ old('birth_date') }}">
                        @error('birth_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Agama</label>
                        <select name="agama" class="form-select @error('agama') is-invalid @enderror">
                            <option value="">-- Pilih --</option>
                            @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agama)
                            <option value="{{ $agama }}" {{ old('agama') == $agama ? 'selected' : '' }}>{{ $agama }}</option>
                            @endforeach
                        </select>
                        @error('agama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="class" class="form-control @error('class') is-invalid @enderror" value="{{ old('class') }}" placeholder="X IPA 1">
                        @error('class')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Anak Ke-</label>
                        <input type="number" name="child_order" class="form-control @error('child_order') is-invalid @enderror" value="{{ old('child_order') }}" placeholder="1" min="1">
                        @error('child_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Jumlah Saudara</label>
                        <input type="number" name="siblings_count" class="form-control @error('siblings_count') is-invalid @enderror" value="{{ old('siblings_count') }}" placeholder="2" min="0">
                        @error('siblings_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Golongan Darah</label>
                        <select name="blood_type" class="form-select @error('blood_type') is-invalid @enderror">
                            <option value="">-- Pilih --</option>
                            @foreach(['A', 'B', 'AB', 'O'] as $blood)
                            <option value="{{ $blood }}" {{ old('blood_type') == $blood ? 'selected' : '' }}>{{ $blood }}</option>
                            @endforeach
                        </select>
                        @error('blood_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Alamat Lengkap</label>
                        <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror" placeholder="Jl. Raya Bandung No. 123">{{ old('address') }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                                <input type="text" name="father_name" class="form-control" value="{{ old('father_name') }}" placeholder="Sulaiman Anwar, ST">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Usia Ayah</label>
                                <input type="number" name="father_age" class="form-control" value="{{ old('father_age') }}" placeholder="45" min="1">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pendidikan Ayah</label>
                                <input type="text" name="father_education" class="form-control" value="{{ old('father_education') }}" placeholder="S1 / SMA / SD">
                            </div>
                            <div class="mb-0">
                                <label class="form-label">Pekerjaan Ayah</label>
                                <input type="text" name="father_job" class="form-control" value="{{ old('father_job') }}" placeholder="PNS / Swasta">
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
                                <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name') }}" placeholder="Siti Sholihah">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Usia Ibu</label>
                                <input type="number" name="mother_age" class="form-control" value="{{ old('mother_age') }}" placeholder="40" min="1">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Pendidikan Ibu</label>
                                <input type="text" name="mother_education" class="form-control" value="{{ old('mother_education') }}" placeholder="S1 / SMA / SD">
                            </div>
                            <div class="mb-0">
                                <label class="form-label">Pekerjaan Ibu</label>
                                <input type="text" name="mother_job" class="form-control" value="{{ old('mother_job') }}" placeholder="IRT / PNS">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Data Wali (Opsional) -->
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
                        <input type="text" name="guardian_name" class="form-control" value="{{ old('guardian_name') }}" placeholder="Nama wali jika ada">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. Telepon Wali</label>
                        <input type="text" name="guardian_phone" class="form-control" value="{{ old('guardian_phone') }}" placeholder="081234567890">
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save me-2"></i> Simpan Data Siswa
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
