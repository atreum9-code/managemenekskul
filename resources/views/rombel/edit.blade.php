@extends('layouts.app')

@section('title', 'Edit Rombel')

@section('content')
<div class="container">
    <h2>Edit Rombel</h2>
    <form method="POST" action="{{ route('rombel.update', $rombel->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Rombel</label>
            <input type="text" name="nama" id="nama" class="form-control" value="{{ $rombel->nama }}" required>
        </div>
        <div class="mb-3">
            <label for="kelas_id" class="form-label">Kelas</label>
            <select name="kelas_id" id="kelas_id" class="form-control" required>
                @foreach($kelas as $kls)
                    <option value="{{ $kls->id }}" @if($rombel->kelas_id == $kls->id) selected @endif>{{ $kls->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="jurusan_id" class="form-label">Jurusan</label>
            <select name="jurusan_id" id="jurusan_id" class="form-control" required>
                @foreach($jurusan as $jrs)
                    <option value="{{ $jrs->id }}" @if($rombel->jurusan_id == $jrs->id) selected @endif>{{ $jrs->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="wali_guru_id" class="form-label">Wali Guru</label>
            <select name="wali_guru_id" id="wali_guru_id" class="form-control">
                <option value="">-- Pilih Guru --</option>
                @foreach($guru as $gr)
                    <option value="{{ $gr->id }}" @if($rombel->wali_guru_id == $gr->id) selected @endif>{{ $gr->nama }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('rombel.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
