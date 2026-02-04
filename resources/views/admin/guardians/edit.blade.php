@extends('layouts.app')

@section('title', 'Edit Data Wali/Orang Tua - Buku Induk Digital')

@section('content')
<div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">✏️ Edit Data Wali/Orang Tua</h2>
            <p class="text-muted mb-0">Perbarui data orang tua & wali siswa</p>
        </div>
        <a href="{{ route('guardians.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <!-- Info Siswa -->
    <div class="alert alert-info mb-4">
        <strong>Siswa:</strong> {{ $guardian->student->name }} ({{ $guardian->student->nis }})
    </div>

    <form action="{{ route('guardians.update', $guardian) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row g-4">
            <!-- DATA AYAH -->
            <div class="col-md-12">
                <h5 class="fw-bold mb-3" style="color: #4facfe;">👨 Data Ayah</h5>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Lengkap Ayah</label>
                <input type="text" name="father_name" class="form-control @error('father_name') is-invalid @enderror" value="{{ old('father_name', $guardian->father_name) }}">
                @error('father_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">NIK Ayah</label>
                <input type="text" name="father_nik" class="form-control @error('father_nik') is-invalid @enderror" value="{{ old('father_nik', $guardian->father_nik) }}" maxlength="16">
                @error('father_nik')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal Lahir Ayah</label>
                <input type="date" name="father_birth_date" class="form-control @error('father_birth_date') is-invalid @enderror" value="{{ old('father_birth_date', $guardian->father_birth_date?->format('Y-m-d')) }}">
                @error('father_birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Pendidikan Ayah</label>
                <select name="father_education" class="form-select @error('father_education') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($educations as $edu)
                    <option value="{{ $edu }}" {{ old('father_education', $guardian->father_education) == $edu ? 'selected' : '' }}>{{ $edu }}</option>
                    @endforeach
                </select>
                @error('father_education')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Pekerjaan Ayah</label>
                <input type="text" name="father_occupation" class="form-control @error('father_occupation') is-invalid @enderror" value="{{ old('father_occupation', $guardian->father_occupation) }}">
                @error('father_occupation')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Penghasilan Ayah</label>
                <select name="father_income" class="form-select @error('father_income') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($incomes as $income)
                    <option value="{{ $income }}" {{ old('father_income', $guardian->father_income) == $income ? 'selected' : '' }}>{{ $income }}</option>
                    @endforeach
                </select>
                @error('father_income')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Nomor Telepon Ayah</label>
                <input type="text" name="father_phone" class="form-control @error('father_phone') is-invalid @enderror" value="{{ old('father_phone', $guardian->father_phone) }}">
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
                <input type="text" name="mother_name" class="form-control @error('mother_name') is-invalid @enderror" value="{{ old('mother_name', $guardian->mother_name) }}">
                @error('mother_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">NIK Ibu</label>
                <input type="text" name="mother_nik" class="form-control @error('mother_nik') is-invalid @enderror" value="{{ old('mother_nik', $guardian->mother_nik) }}" maxlength="16">
                @error('mother_nik')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal Lahir Ibu</label>
                <input type="date" name="mother_birth_date" class="form-control @error('mother_birth_date') is-invalid @enderror" value="{{ old('mother_birth_date', $guardian->mother_birth_date?->format('Y-m-d')) }}">
                @error('mother_birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Pendidikan Ibu</label>
                <select name="mother_education" class="form-select @error('mother_education') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($educations as $edu)
                    <option value="{{ $edu }}" {{ old('mother_education', $guardian->mother_education) == $edu ? 'selected' : '' }}>{{ $edu }}</option>
                    @endforeach
                </select>
                @error('mother_education')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Pekerjaan Ibu</label>
                <input type="text" name="mother_occupation" class="form-control @error('mother_occupation') is-invalid @enderror" value="{{ old('mother_occupation', $guardian->mother_occupation) }}">
                @error('mother_occupation')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Penghasilan Ibu</label>
                <select name="mother_income" class="form-select @error('mother_income') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($incomes as $income)
                    <option value="{{ $income }}" {{ old('mother_income', $guardian->mother_income) == $income ? 'selected' : '' }}>{{ $income }}</option>
                    @endforeach
                </select>
                @error('mother_income')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Nomor Telepon Ibu</label>
                <input type="text" name="mother_phone" class="form-control @error('mother_phone') is-invalid @enderror" value="{{ old('mother_phone', $guardian->mother_phone) }}">
                @error('mother_phone')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12"><hr></div>

            <!-- DATA WALI (OPSIONAL) -->
            <div class="col-md-12">
                <h5 class="fw-bold mb-3" style="color: #43e97b;">👤 Data Wali (Jika Ada)</h5>
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Lengkap Wali</label>
                <input type="text" name="guardian_name" class="form-control @error('guardian_name') is-invalid @enderror" value="{{ old('guardian_name', $guardian->guardian_name) }}">
                @error('guardian_name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Hubungan dengan Siswa</label>
                <select name="guardian_relationship" class="form-select @error('guardian_relationship') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($relationships as $rel)
                    <option value="{{ $rel }}" {{ old('guardian_relationship', $guardian->guardian_relationship) == $rel ? 'selected' : '' }}>{{ $rel }}</option>
                    @endforeach
                </select>
                @error('guardian_relationship')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">NIK Wali</label>
                <input type="text" name="guardian_nik" class="form-control @error('guardian_nik') is-invalid @enderror" value="{{ old('guardian_nik', $guardian->guardian_nik) }}" maxlength="16">
                @error('guardian_nik')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Tanggal Lahir Wali</label>
                <input type="date" name="guardian_birth_date" class="form-control @error('guardian_birth_date') is-invalid @enderror" value="{{ old('guardian_birth_date', $guardian->guardian_birth_date?->format('Y-m-d')) }}">
                @error('guardian_birth_date')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Pendidikan Wali</label>
                <select name="guardian_education" class="form-select @error('guardian_education') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($educations as $edu)
                    <option value="{{ $edu }}" {{ old('guardian_education', $guardian->guardian_education) == $edu ? 'selected' : '' }}>{{ $edu }}</option>
                    @endforeach
                </select>
                @error('guardian_education')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Pekerjaan Wali</label>
                <input type="text" name="guardian_occupation" class="form-control @error('guardian_occupation') is-invalid @enderror" value="{{ old('guardian_occupation', $guardian->guardian_occupation) }}">
                @error('guardian_occupation')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Nomor Telepon Wali</label>
                <input type="text" name="guardian_phone" class="form-control @error('guardian_phone') is-invalid @enderror" value="{{ old('guardian_phone', $guardian->guardian_phone) }}">
                @error('guardian_phone')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Penghasilan Wali</label>
                <select name="guardian_income" class="form-select @error('guardian_income') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach($incomes as $income)
                    <option value="{{ $income }}" {{ old('guardian_income', $guardian->guardian_income) == $income ? 'selected' : '' }}>{{ $income }}</option>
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
                <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror">{{ old('address', $guardian->address) }}</textarea>
                @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-12">
                <label class="form-label">Catatan Tambahan</label>
                <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $guardian->notes) }}</textarea>
                @error('notes')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-save me-2"></i> Update Data Wali/Orang Tua
            </button>
            <a href="{{ route('guardians.index') }}" class="btn btn-secondary btn-lg">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
