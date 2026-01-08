@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
<div class="container">
    <h2>Edit Kelas</h2>
    <form method="POST" action="{{ route('kelas.update', $kelas) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Kelas</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ $kelas->nama }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
