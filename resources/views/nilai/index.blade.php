@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Data Nilai</h1>

    @if(in_array(Auth::user()->role, ['admin', 'instruktur', 'guru']))
        <a href="{{ route('nilai.export.excel') }}" class="btn btn-success mb-3">
            Export Excel
        </a>
        <a href="{{ route('nilai.export.pdf') }}" class="btn btn-danger mb-3">
            Export PDF
        </a>
        <a href="{{ route('nilai.create') }}" class="btn btn-primary mb-3">
            Tambah Nilai
        </a>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Siswa</th>
                <th>Ekskul</th>
                <th>Nilai</th>
                <th>Keterangan</th>
                @if(in_array(Auth::user()->role, ['admin', 'instruktur', 'guru']))
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($nilais as $nilai)
            <tr>
                <td>{{ $nilai->id }}</td>
                <td>{{ $nilai->siswa?->nama ?? '-' }}</td>
                <td>{{ $nilai->ekskul?->nama ?? '-' }}</td>
                <td>{{ $nilai->nilai }}</td>
                <td>{{ $nilai->catatan }}</td>

                @if(in_array(Auth::user()->role, ['admin', 'instruktur', 'guru']))
                <td>
                    <a href="{{ route('nilai.edit', $nilai->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('nilai.destroy', $nilai->id) }}"
                          method="POST"
                          style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
