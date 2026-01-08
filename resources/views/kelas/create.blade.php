@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
<div class="container">
    <h2>Tambah Kelas</h2>
    <form method="POST" action="{{ route('kelas.store') }}">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Kelas</label>
            <input type="text" name="nama" id="nama" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
