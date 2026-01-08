@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="container">
    <h2>Data Siswa</h2>
    <a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">Tambah Siswa</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIS</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Rombel</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($siswa as $sis)
            <tr>
                <td>{{ $sis->nama }}</td>
                <td>{{ $sis->nis }}</td>
                <td>{{ $sis->email }}</td>
                <td>{{ $sis->no_hp }}</td>
                <td>{{ $sis->rombel->nama ?? '-' }}</td>
                <td>
                    <a href="{{ route('siswa.edit', $sis->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('siswa.destroy', $sis->id) }}" method="POST" style="display:inline;">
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
