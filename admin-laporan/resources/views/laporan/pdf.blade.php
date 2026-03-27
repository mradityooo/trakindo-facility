<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Biaya Kerusakan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .header {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 10px;
        }

        .header-table {
            width: 100%;
        }

        .header-table td {
            vertical-align: middle;
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin: 15px 0;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th, table.data td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        table.data th {
            background: #eee;
        }

        .footer {
            margin-top: 20px;
            font-size: 11px;
            text-align: right;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <table class="header-table">
        <tr>
            <td width="150">
                <img src="{{ public_path('logo_trakindo.png') }}" width="120">
            </td>
            <td>
                <b>PT Trakindo Utama</b><br>
                Facility Maintenance Department<br>
                Jl. Gatot Subroto No. 87, Garuntang, Teluk Betung Selatan
            </td>
        </tr>
    </table>
</div>

<!-- TITLE -->
<div class="title">
    LAPORAN BIAYA MAINTENANCE
</div>

<!-- TANGGAL -->
<div style="margin-bottom:10px;">
    Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y') }}
</div>

<!-- TABLE -->
<table class="data">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Departemen</th>
            <th>Kerusakan</th>
            <th>Tanggal</th>
            <th>Biaya</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($laporan as $row)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $row->nama }}</td>
            <td>{{ $row->departemen }}</td>
            <td>{{ $row->kerusakan }}</td>
            <td>{{ \Carbon\Carbon::parse($row->created_at)->format('d-m-Y') }}</td>
            <td>Rp {{ number_format($row->biaya,0,',','.') }}</td>
            <td>{{ $row->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- FOOTER -->
<div class="footer">
    Dicetak oleh sistem pada {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
</div>

</body>
</html>