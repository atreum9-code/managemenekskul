@extends('layouts.app')

@section('title', 'Registrasi Ekskul')

@section('content')
<div class="container">
    <h2 class="mb-4">Registrasi Ekskul</h2>
    @if(Auth::user()->role === 'instruktur' || Auth::user()->role === 'admin')
<div class="mb-3">
<a href="{{ route('registrasi-ekskul.konfirmasi') }}" class="btn btn-warning">
Konfirmasi Pendaftaran Ekskul
</a>
</div>
@endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('registrasi-ekskul.store') }}">
        @csrf
        <div class="mb-3">
            <label for="ekskul_id" class="form-label">Pilih Ekskul</label>
            <select name="ekskul_id" id="ekskul_id" class="form-control" required>
                <option value="">-- Pilih Ekskul --</option>
                @foreach($ekskulList as $ekskul)
                    <option value="{{ $ekskul->id }}">{{ $ekskul->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="jadwal_ekskul_id" class="form-label">Pilih Jadwal</label>
            <select name="jadwal_ekskul_id" id="jadwal_ekskul_id" class="form-control" required>
                <option value="">-- Pilih Jadwal --</option>
                @foreach($jadwalList as $jadwal)
                    <option value="{{ $jadwal->id }}">{{ $jadwal->hari }} ({{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }})</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Daftar Ekskul</button>
    </form>
    <hr>
    <h4>Ekskul yang sudah didaftarkan:</h4>
    <ul>
        @forelse($registrasi as $reg)
            <li>{{ $reg->ekskul->nama }} - {{ $reg->jadwalEkskul->hari }} ({{ $reg->status }})</li>
        @empty
            <li>Belum ada pendaftaran ekskul.</li>
        @endforelse
    </ul>
</div>
@endsection
