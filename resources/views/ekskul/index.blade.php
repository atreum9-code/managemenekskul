@extends('layouts.app')

@section('title', 'Data Ekskul')

@section('content')
<div class="container">
    <h2>Data Ekskul</h2>
    <a href="{{ route('ekskul.create') }}" class="btn btn-primary mb-3">Tambah Ekskul</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Instruktur</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ekskuls as $ekskul)
            <tr>
                <td>{{ $ekskul->nama }}</td>
                <td>{{ $ekskul->nama_instruktur }}</td>
                <td>{{ $ekskul->jam_mulai }}</td>
                <td>{{ $ekskul->jam_selesai }}</td>
                <td>
                    <a href="{{ route('ekskul.edit', $ekskul->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('ekskul.destroy', $ekskul->id) }}" method="POST" style="display:inline;">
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
