@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Tambah Registrasi Ekskul</h1>
    <form action="{{ route('registrasi-ekskul.store') }}" method="POST">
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
            <label for="tanggal_daftar" class="form-label">Tanggal Daftar</label>
            <input type="date" name="tanggal_daftar" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('registrasi-ekskul.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
