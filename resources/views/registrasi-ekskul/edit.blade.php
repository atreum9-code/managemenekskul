@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Edit Registrasi Ekskul</h1>
    <form action="{{ route('registrasi-ekskul.update', $registrasiEkskul->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="siswa_id" class="form-label">Siswa ID</label>
            <input type="number" name="siswa_id" class="form-control" value="{{ $registrasiEkskul->siswa_id }}" required>
        </div>
        <div class="mb-3">
            <label for="ekskul_id" class="form-label">Ekskul ID</label>
            <input type="number" name="ekskul_id" class="form-control" value="{{ $registrasiEkskul->ekskul_id }}" required>
        </div>
        <div class="mb-3">
            <label for="tanggal_daftar" class="form-label">Tanggal Daftar</label>
            <input type="date" name="tanggal_daftar" class="form-control" value="{{ $registrasiEkskul->tanggal_daftar }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('registrasi-ekskul.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
