@extends('layouts.app')

@section('title', 'Tambah Ekskul')

@section('content')
<div class="container">
    <h2>Tambah Ekskul</h2>
    <form method="POST" action="{{ route('ekskul.store') }}">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Ekskul</label>
            <input type="text" name="nama" id="nama" class="form-control" required>
        </div>
        <div class="mb-3">
                <label for="nama_instruktur" class="form-label">Nama Instruktur</label>
                <select name="nama_instruktur" id="nama_instruktur" class="form-control" required>
                    <option value="">-- Pilih Guru --</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->nama }}">{{ $guru->nama }}</option>
                    @endforeach
                </select>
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
        <a href="{{ route('ekskul.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
