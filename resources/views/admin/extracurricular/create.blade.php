@extends('layouts.app')

@section('title','Tambah Ekstrakurikuler')

@section('content')
<div class="content-card">
<h4 class="fw-bold mb-3">➕ Tambah Ekstrakurikuler</h4>

<form method="POST" action="{{ route('extracurricular.store') }}">
@csrf

<div class="mb-3">
<label>Siswa</label>
<select name="student_id" class="form-select" required>
@foreach($students as $s)
<option value="{{ $s->id }}">{{ $s->name }} - {{ $s->nis }}</option>
@endforeach
</select>
</div>

<div class="mb-3">
<label>Nama Kegiatan</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label>Posisi</label>
<input type="text" name="position" class="form-control" placeholder="Ketua / Anggota">
</div>

<div class="mb-3">
<label>Tahun</label>
<input type="number" name="year" class="form-control" value="{{ date('Y') }}">
</div>

<div class="mb-3">
<label>Prestasi</label>
<input type="text" name="achievement" class="form-control">
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('extracurricular.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div>
@endsection
