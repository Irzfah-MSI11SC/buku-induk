<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Siswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }
        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 5px;
        }
        h2 {
            text-align: center;
            font-size: 14px;
            margin-top: 0;
            margin-bottom: 20px;
            font-weight: normal;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #667eea;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
        }
        .stats {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f0f0f0;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>LAPORAN DATA SISWA</h1>
    <h2>Buku Induk Digital</h2>

    <div class="stats">
        <strong>Total Siswa:</strong> {{ $students->count() }} | 
        <strong>Laki-laki:</strong> {{ $students->where('gender', 'L')->count() }} | 
        <strong>Perempuan:</strong> {{ $students->where('gender', 'P')->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">NIS</th>
                <th width="25%">Nama Lengkap</th>
                <th width="5%">L/P</th>
                <th width="20%">Tempat, Tanggal Lahir</th>
                <th width="10%">Agama</th>
                <th width="15%">Kelas</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $index => $student)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $student->nis }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->gender }}</td>
                <td>{{ $student->birth_place }}, {{ $student->birth_date ? $student->birth_date->format('d/m/Y') : '-' }}</td>
                <td>{{ $student->religion }}</td>
                <td>{{ $student->class ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d F Y, H:i') }} WIB
    </div>
</body>
</html>
