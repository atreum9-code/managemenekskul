@extends('layouts.app')

@section('title', 'Edit Jadwal Ekskul')

@section('content')
<div class="container">
    <h2>Edit Jadwal Ekskul</h2>
    <form method="POST" action="{{ route('jadwal-ekskul.update', $jadwal_ekskul->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="ekskul_id" class="form-label">Ekskul</label>
            <select name="ekskul_id" id="ekskul_id" class="form-control" required>
                @foreach($ekskuls as $ekskul)
                    <option value="{{ $ekskul->id }}" @if($jadwal_ekskul->ekskul_id == $ekskul->id) selected @endif>{{ $ekskul->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="hari" class="form-label">Hari</label>
            <select name="hari" id="hari" class="form-control" required>
                <option value="senin" @if($jadwal_ekskul->hari == 'senin') selected @endif>Senin</option>
                <option value="selasa" @if($jadwal_ekskul->hari == 'selasa') selected @endif>Selasa</option>
                <option value="rabu" @if($jadwal_ekskul->hari == 'rabu') selected @endif>Rabu</option>
                <option value="kamis" @if($jadwal_ekskul->hari == 'kamis') selected @endif>Kamis</option>
                <option value="jumat" @if($jadwal_ekskul->hari == 'jumat') selected @endif>Jumat</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="lokasi" class="form-label">Lokasi Ekskul</label>
            <input type="text" name="lokasi" id="lokasi" class="form-control" value="{{ $jadwal_ekskul->lokasi }}" required>
        </div>
        <div class="mb-3">
            <label for="jam_mulai" class="form-label">Jam Mulai</label>
            <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" value="{{ $jadwal_ekskul->jam_mulai }}" required>
        </div>
        <div class="mb-3">
            <label for="jam_selesai" class="form-label">Jam Selesai</label>
            <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" value="{{ $jadwal_ekskul->jam_selesai }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('jadwal-ekskul.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
