@extends('layouts.app')

@section('title', 'Data Jurusan')

@section('content')
<div class="container">
    <h2>Data Jurusan</h2>
    <a href="{{ route('jurusan.create') }}" class="btn btn-primary mb-3">Tambah Jurusan</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jurusan as $jrs)
            <tr>
                <td>{{ $jrs->nama }}</td>
                <td>
                    <a href="{{ route('jurusan.edit', $jrs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('jurusan.destroy', $jrs->id) }}" method="POST" style="display:inline;">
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
