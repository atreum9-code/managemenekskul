@extends('layouts.app')

@section('title', 'Konfirmasi Ekskul')

@section('content')

<div class="container"> <h3>Konfirmasi Pendaftaran Ekskul</h3>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama Siswa</th>
            <th>Ekskul</th>
            <th>Jadwal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($registrasi as $r)
        <tr>
            <td>{{ $r->siswa->nama }}</td>
            <td>{{ $r->ekskul->nama }}</td>
            <td>{{ $r->jadwalEkskul->hari }} {{ $r->jadwalEkskul->jam_mulai }} - {{ $r->jadwalEkskul->jam_selesai }}</td>
            <td>{{ $r->status }}</td>
            <td>
                <form action="{{ route('registrasi-ekskul.terima', $r->id) }}" method="POST" style="display:inline">
                    @csrf
                    <button class="btn btn-success btn-sm">Terima</button>
                </form>

                <form action="{{ route('registrasi-ekskul.tolak', $r->id) }}" method="POST" style="display:inline">
                    @csrf
                    <button class="btn btn-danger btn-sm">Tolak</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div> @endsection