<html>
<head>
    <title>Export Nilai Ekskul PDF</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 4px; }
    </style>
</head>
<body>
    <h2>Data Nilai Ekskul</h2>
    <table>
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
</body>
</html>
