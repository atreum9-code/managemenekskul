@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Edit Absensi</h1>
    <form action="{{ route('absensi.update', $absensi->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="siswa_id" class="form-label">Siswa ID</label>
            <input type="number" name="siswa_id" class="form-control" value="{{ $absensi->siswa_id }}" required>
        </div>
        <div class="mb-3">
            <label for="jadwal_ekskul_id" class="form-label">Jadwal Ekskul ID</label>
            <input type="number" name="jadwal_ekskul_id" class="form-control" value="{{ $absensi->jadwal_ekskul_id }}" required>
        </div>
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $absensi->tanggal }}" required>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <input type="text" name="status" class="form-control" value="{{ $absensi->status }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('absensi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
