@extends('layouts.app')

@section('title', 'Edit Ekskul')

@section('content')
<div class="container">
    <h2>Edit Ekskul</h2>
    <form method="POST" action="{{ route('ekskul.update', $ekskul->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Ekskul</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ $ekskul->nama }}" required>
        </div>
        <div class="mb-3">
                <label for="nama_instruktur" class="form-label">Nama Instruktur</label>
                <select name="nama_instruktur" id="nama_instruktur" class="form-control" required>
                    <option value="">-- Pilih Guru --</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->nama }}" {{ $ekskul->nama_instruktur == $guru->nama ? 'selected' : '' }}>{{ $guru->nama }}</option>
                    @endforeach
                </select>
        </div>
        <div class="mb-3">
            <label for="jam_mulai" class="form-label">Jam Mulai</label>
            <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" value="{{ $ekskul->jam_mulai }}" required>
        </div>
        <div class="mb-3">
            <label for="jam_selesai" class="form-label">Jam Selesai</label>
            <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" value="{{ $ekskul->jam_selesai }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('ekskul.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
