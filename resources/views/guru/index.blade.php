@extends('layouts.app')

@section('title', 'Data Guru')

@section('content')
<div class="container">
    <h2>Data Guru</h2>
    <a href="{{ route('guru.create') }}" class="btn btn-primary mb-3">Tambah Guru</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIP</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($guru as $gr)
            <tr>
                <td>{{ $gr->nama }}</td>
                <td>{{ $gr->nip }}</td>
                <td>{{ $gr->email }}</td>
                <td>{{ $gr->no_hp }}</td>
                <td>
                    <a href="{{ route('guru.edit', $gr->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('guru.destroy', $gr->id) }}" method="POST" style="display:inline;">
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
