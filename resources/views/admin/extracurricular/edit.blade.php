@extends('layouts.app')

@section('title','Edit Ekstrakurikuler')

@section('content')
<div class="content-card">
<h4 class="fw-bold mb-3">✏️ Edit Ekstrakurikuler</h4>

<form method="POST" action="{{ route('extracurricular.update', $extracurricular) }}">
@csrf
@method('PUT')

@include('admin.extracurricular.form')

<button class="btn btn-primary">Update</button>
<a href="{{ route('extracurricular.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div>
@endsection
