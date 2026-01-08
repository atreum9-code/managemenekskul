@extends('layouts.app')

@section('title', 'Tambah Rombel')

@section('content')
<div class="container">
    <h2>Tambah Rombel</h2>
    <form method="POST" action="{{ route('rombel.store') }}">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Rombel</label>
            <input type="text" name="nama" id="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="kelas_id" class="form-label">Kelas</label>
            <select name="kelas_id" id="kelas_id" class="form-control" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach($kelas as $kls)
                    <option value="{{ $kls->id }}">{{ $kls->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="jurusan_id" class="form-label">Jurusan</label>
            <select name="jurusan_id" id="jurusan_id" class="form-control" required>
                <option value="">-- Pilih Jurusan --</option>
                @foreach($jurusan as $jrs)
                    <option value="{{ $jrs->id }}">{{ $jrs->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="wali_guru_id" class="form-label">Wali Guru</label>
            <select name="wali_guru_id" id="wali_guru_id" class="form-control">
                <option value="">-- Pilih Guru --</option>
                @foreach($guru as $gr)
                    <option value="{{ $gr->id }}">{{ $gr->nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('rombel.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
