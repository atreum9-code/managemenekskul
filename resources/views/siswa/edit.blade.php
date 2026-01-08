@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
<div class="container">
    <h2>Edit Siswa</h2>
    <form method="POST" action="{{ route('siswa.update', $siswa->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Siswa</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ $siswa->nama }}" required>
        </div>
        <div class="mb-3">
            <label for="nis" class="form-label">NIS</label>
            <input type="text" name="nis" id="nis" class="form-control" value="{{ $siswa->nis }}" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ $siswa->email }}" required>
        </div>
        <div class="mb-3">
            <label for="no_hp" class="form-label">No HP</label>
            <input type="text" name="no_hp" id="no_hp" class="form-control" value="{{ $siswa->no_hp }}">
        </div>
        <div class="mb-3">
            <label for="rombel_id" class="form-label">Rombel</label>
            <select name="rombel_id" id="rombel_id" class="form-control" required>
                @foreach($rombels as $rombel)
                    <option value="{{ $rombel->id }}" @if($siswa->rombel_id == $rombel->id) selected @endif>{{ $rombel->nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
