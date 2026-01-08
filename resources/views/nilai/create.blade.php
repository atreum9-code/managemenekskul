@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Tambah Nilai</h1>
    <form action="{{ route('nilai.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="siswa_id" class="form-label">Siswa ID</label>
            <input type="number" name="siswa_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="ekskul_id" class="form-label">Ekskul ID</label>
            <input type="number" name="ekskul_id" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="nilai" class="form-label">Nilai</label>
            <input type="number" name="nilai" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="catatan" class="form-label">Catatan</label>
            <input type="text" name="catatan" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
