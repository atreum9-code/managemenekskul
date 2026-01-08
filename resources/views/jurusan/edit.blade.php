@extends('layouts.app')

@section('title', 'Edit Jurusan')

@section('content')
<div class="container">
    <h2>Edit Jurusan</h2>
    <form method="POST" action="{{ route('jurusan.update', $jurusan->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Jurusan</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ $jurusan->nama }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
