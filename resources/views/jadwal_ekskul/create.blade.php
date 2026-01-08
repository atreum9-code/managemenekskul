@extends('layouts.app')

@section('title', 'Tambah Jadwal Ekskul')

@section('content')
<div class="container">
    <h2>Tambah Jadwal Ekskul</h2>
    <form method="POST" action="{{ route('jadwal-ekskul.store') }}">
        @csrf
        <div class="mb-3">
            <label for="ekskul_id" class="form-label">Ekskul</label>
            <select name="ekskul_id" id="ekskul_id" class="form-control" required>
                <option value="">-- Pilih Ekskul --</option>
                @foreach($ekskuls as $ekskul)
                    <option value="{{ $ekskul->id }}">{{ $ekskul->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="hari" class="form-label">Hari</label>
            <select name="hari" id="hari" class="form-control" required>
                <option value="">-- Pilih Hari --</option>
                <option value="senin">Senin</option>
                <option value="selasa">Selasa</option>
                <option value="rabu">Rabu</option>
                <option value="kamis">Kamis</option>
                <option value="jumat">Jumat</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="lokasi" class="form-label">Lokasi Ekskul</label>
            <input type="text" name="lokasi" id="lokasi" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="jam_mulai" class="form-label">Jam Mulai</label>
            <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="jam_selesai" class="form-label">Jam Selesai</label>
            <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('jadwal-ekskul.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
