@extends('layouts.app')
@section('content')
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Siswa</th>
            <th>Ekskul</th>
            <th>Nilai</th>
            <th>Catatan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($nilais as $nilai)
        <tr>
            <td>{{ $nilai->id }}</td>
            <td>{{ $nilai->siswa ? $nilai->siswa->nama : '-' }}</td>
            <td>{{ $nilai->ekskul ? $nilai->ekskul->nama : '-' }}</td>
            <td>{{ $nilai->nilai }}</td>
            <td>{{ $nilai->catatan }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
