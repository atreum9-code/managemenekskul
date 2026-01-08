@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Data Absensi</h1>
    @if(Auth::user()->role !== 'siswa')
        <a href="{{ route('absensi.create') }}" class="btn btn-primary mb-3">Tambah Absensi</a>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Siswa</th>
                <th>Jadwal Ekskul</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absensis as $absensi)
            <tr>
                <td>{{ $absensi->id }}</td>
                <td>{{ $absensi->siswa ? $absensi->siswa->nama : '-' }}</td>
                <td>{{ $absensi->jadwalEkskul && $absensi->jadwalEkskul->ekskul ? $absensi->jadwalEkskul->ekskul->nama : '-' }}</td>
                <td>{{ $absensi->tanggal }}</td>
                <td>{{ $absensi->status ?? '-' }}</td>
                <td>
                    @if(Auth::user()->role !== 'siswa')
                        <a href="{{ route('absensi.edit', $absensi->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('absensi.destroy', $absensi->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
