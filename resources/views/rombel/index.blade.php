@extends('layouts.app')

@section('title', 'Data Rombel')

@section('content')
<div class="container">
    <h2>Data Rombel</h2>
    <a href="{{ route('rombel.create') }}" class="btn btn-primary mb-3">Tambah Rombel</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Wali Guru</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rombels as $rombel)
            <tr>
                <td>{{ $rombel->nama }}</td>
                <td>{{ $rombel->kelas->nama ?? '-' }}</td>
                <td>{{ $rombel->jurusan->nama ?? '-' }}</td>
                <td>{{ $rombel->waliGuru->nama ?? '-' }}</td>
                <td>
                    <a href="{{ route('rombel.edit', $rombel->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('rombel.destroy', $rombel->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
