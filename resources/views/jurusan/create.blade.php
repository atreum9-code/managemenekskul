@extends('layouts.app')

@section('title', 'Tambah Jurusan')

@section('content')
<div class="container">
    <h2>Tambah Jurusan</h2>
    <form method="POST" action="{{ route('jurusan.store') }}">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Jurusan</label>
            <input type="text" name="nama" id="nama" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
