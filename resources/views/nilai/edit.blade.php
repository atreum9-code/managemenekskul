@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Edit Nilai</h1>
    <form action="{{ route('nilai.update', $nilai->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="siswa_id" class="form-label">Siswa ID</label>
            <input type="number" name="siswa_id" class="form-control" value="{{ $nilai->siswa_id }}" required>
        </div>
        <div class="mb-3">
            <label for="ekskul_id" class="form-label">Ekskul ID</label>
            <input type="number" name="ekskul_id" class="form-control" value="{{ $nilai->ekskul_id }}" required>
        </div>
        <div class="mb-3">
            <label for="nilai" class="form-label">Nilai</label>
            <input type="number" name="nilai" class="form-control" value="{{ $nilai->nilai }}" required>
        </div>
        <div class="mb-3">
            <label for="catatan" class="form-label">Catatan</label>
            <input type="text" name="catatan" class="form-control" value="{{ $nilai->catatan }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
