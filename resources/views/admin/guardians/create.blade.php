@extends('layouts.app')

@section('title', 'Tambah Data Wali/Orang Tua - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">👨‍👩‍👧 Tambah Data Wali/Orang Tua</h2>
            <p class="text-muted mb-0">Input data orang tua & wali siswa</p>
        </div>
        <a href="{{ route('guardians.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <form action="{{ route('guardians.store') }}" method="POST">
        @csrf
        
        <div class="row g-4">
            <!-- Pilih Siswa -->
            <div class="col-md-12">
                <label class="form-label">Pilih Siswa <span class="text-danger">*</span></label>
                <select name="student_id" class="form-select @error('student_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                        {{ $student->nis }} - {{ $student->name }}
                    </option>
                    @endforeach
                </select>
                @error('student_id')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if($students->isEmpty())
                <small class="text-warning">⚠️ Semua siswa sudah memiliki data wali/orang tua</small>
                @endif
            </div>

            <div class="col-md-12"><hr></div>

            <!-- DATA AYAH -->
            <div class="col-md-12">
                <h5 class="fw-bold mb-3" style="color: #4facfe;">👨 Data Ayah</h5>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Lengkap Ayah</label>
                <input type="text" name="father_name" class="form-control @error('father_name') is-invalid @enderror" value="{{ old('father_name') }}" placeholder="Nama ayah kandung">
                @error('father_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">NIK Ayah</label>
                <input type="text" name="father_nik" class="form-control @error('father_nik') is-invalid @enderror" value="{{ old('father_nik') }}" placeholder="16 digit NIK" maxlength="16">
                @error('father_nik')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal Lahir Ayah</label>
                <input type="date" name="father_birth_date" class="form-control @error('father_birth_date') is-invalid @enderror" value="{{ old('father_birth_date') }}">
                @error('father_birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Pendidikan Ayah</label>
                <select name="father_education" class="form-select @error('father_education') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($educations as $edu)
                    <option value="{{ $edu }}" {{ old('father_education') == $edu ? 'selected' : '' }}>{{ $edu }}</option>
                    @endforeach
                </select>
                @error('father_education')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Pekerjaan Ayah</label>
                <input type="text" name="father_occupation" class="form-control @error('father_occupation') is-invalid @enderror" value="{{ old('father_occupation') }}" placeholder="Wiraswasta, PNS, dll">
                @error('father_occupation')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Penghasilan Ayah</label>
                <select name="father_income" class="form-select @error('father_income') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($incomes as $income)
                    <option value="{{ $income }}" {{ old('father_income') == $income ? 'selected' : '' }}>{{ $income }}</option>
                    @endforeach
                </select>
                @error('father_income')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Nomor Telepon Ayah</label>
                <input type="text" name="father_phone" class="form-control @error('father_phone') is-invalid @enderror" value="{{ old('father_phone') }}" placeholder="08123456789">
                @error('father_phone')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12"><hr></div>

            <!-- DATA IBU -->
            <div class="col-md-12">
                <h5 class="fw-bold mb-3" style="color: #f093fb;">👩 Data Ibu</h5>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Lengkap Ibu</label>
                <input type="text" name="mother_name" class="form-control @error('mother_name') is-invalid @enderror" value="{{ old('mother_name') }}" placeholder="Nama ibu kandung">
                @error('mother_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">NIK Ibu</label>
                <input type="text" name="mother_nik" class="form-control @error('mother_nik') is-invalid @enderror" value="{{ old('mother_nik') }}" placeholder="16 digit NIK" maxlength="16">
                @error('mother_nik')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal Lahir Ibu</label>
                <input type="date" name="mother_birth_date" class="form-control @error('mother_birth_date') is-invalid @enderror" value="{{ old('mother_birth_date') }}">
                @error('mother_birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Pendidikan Ibu</label>
                <select name="mother_education" class="form-select @error('mother_education') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($educations as $edu)
                    <option value="{{ $edu }}" {{ old('mother_education') == $edu ? 'selected' : '' }}>{{ $edu }}</option>
                    @endforeach
                </select>
                @error('mother_education')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Pekerjaan Ibu</label>
                <input type="text" name="mother_occupation" class="form-control @error('mother_occupation') is-invalid @enderror" value="{{ old('mother_occupation') }}" placeholder="Ibu Rumah Tangga, PNS, dll">
                @error('mother_occupation')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Penghasilan Ibu</label>
                <select name="mother_income" class="form-select @error('mother_income') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($incomes as $income)
                    <option value="{{ $income }}" {{ old('mother_income') == $income ? 'selected' : '' }}>{{ $income }}</option>
                    @endforeach
                </select>
                @error('mother_income')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Nomor Telepon Ibu</label>
                <input type="text" name="mother_phone" class="form-control @error('mother_phone') is-invalid @enderror" value="{{ old('mother_phone') }}" placeholder="08123456789">
                @error('mother_phone')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12"><hr></div>

            <!-- DATA WALI (OPSIONAL) -->
            <div class="col-md-12">
                <h5 class="fw-bold mb-3" style="color: #43e97b;">👤 Data Wali (Jika Ada)</h5>
                <p class="text-muted small">Isi jika siswa tinggal dengan wali selain orang tua kandung</p>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Lengkap Wali</label>
                <input type="text" name="guardian_name" class="form-control @error('guardian_name') is-invalid @enderror" value="{{ old('guardian_name') }}" placeholder="Nama wali">
                @error('guardian_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Hubungan dengan Siswa</label>
                <select name="guardian_relationship" class="form-select @error('guardian_relationship') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($relationships as $rel)
                    <option value="{{ $rel }}" {{ old('guardian_relationship') == $rel ? 'selected' : '' }}>{{ $rel }}</option>
                    @endforeach
                </select>
                @error('guardian_relationship')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">NIK Wali</label>
                <input type="text" name="guardian_nik" class="form-control @error('guardian_nik') is-invalid @enderror" value="{{ old('guardian_nik') }}" placeholder="16 digit NIK" maxlength="16">
                @error('guardian_nik')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Tanggal Lahir Wali</label>
                <input type="date" name="guardian_birth_date" class="form-control @error('guardian_birth_date') is-invalid @enderror" value="{{ old('guardian_birth_date') }}">
                @error('guardian_birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Pendidikan Wali</label>
                <select name="guardian_education" class="form-select @error('guardian_education') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($educations as $edu)
                    <option value="{{ $edu }}" {{ old('guardian_education') == $edu ? 'selected' : '' }}>{{ $edu }}</option>
                    @endforeach
                </select>
                @error('guardian_education')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Pekerjaan Wali</label>
                <input type="text" name="guardian_occupation" class="form-control @error('guardian_occupation') is-invalid @enderror" value="{{ old('guardian_occupation') }}">
                @error('guardian_occupation')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Nomor Telepon Wali</label>
                <input type="text" name="guardian_phone" class="form-control @error('guardian_phone') is-invalid @enderror" value="{{ old('guardian_phone') }}" placeholder="08123456789">
                @error('guardian_phone')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Penghasilan Wali</label>
                <select name="guardian_income" class="form-select @error('guardian_income') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($incomes as $income)
                    <option value="{{ $income }}" {{ old('guardian_income') == $income ? 'selected' : '' }}>{{ $income }}</option>
                    @endforeach
                </select>
                @error('guardian_income')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12"><hr></div>

            <!-- Alamat & Catatan -->
            <div class="col-md-12">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror" placeholder="Alamat tempat tinggal orang tua/wali">{{ old('address') }}</textarea>
                @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Catatan Tambahan</label>
                <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="Catatan penting tentang keluarga (opsional)">{{ old('notes') }}</textarea>
                @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save me-2"></i> Simpan Data Wali/Orang Tua
            </button>
            <a href="{{ route('guardians.index') }}" class="btn btn-secondary btn-lg">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
