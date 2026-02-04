<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Prestasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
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
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #FFD700;
            color: #000;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 9px;
        }
        .stats {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #fff3cd;
            border-radius: 5px;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-primary { background-color: #0d6efd; color: white; }
        .badge-danger { background-color: #dc3545; color: white; }
        .badge-warning { background-color: #ffc107; color: black; }
        .badge-success { background-color: #198754; color: white; }
    </style>
</head>
<body>
    <h1>LAPORAN PRESTASI SISWA</h1>
    <h2>Buku Induk Digital</h2>

    <div class="stats">
        <strong>Total Prestasi:</strong> {{ $achievements->count() }} | 
        <strong>Siswa Berprestasi:</strong> {{ $achievements->pluck('student_id')->unique()->count() }} | 
        <strong>Juara 1:</strong> {{ $achievements->where('rank', 'Juara 1')->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Nama Siswa</th>
                <th width="20%">Prestasi</th>
                <th width="12%">Kategori</th>
                <th width="12%">Level</th>
                <th width="10%">Peringkat</th>
                <th width="8%">Tahun</th>
                <th width="10%">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($achievements as $index => $achievement)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $achievement->student->name }}<br><small>{{ $achievement->student->nis }}</small></td>
                <td>{{ $achievement->title }}</td>
                <td>{{ $achievement->category }}</td>
                <td>{{ $achievement->level }}</td>
                <td>{{ $achievement->rank }}</td>
                <td>{{ $achievement->year }}</td>
                <td>{{ $achievement->date ? $achievement->date->format('d/m/Y') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d F Y, H:i') }} WIB
    </div>
</body>
</html>
