<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Laporan Kerusakan</title>

<style>

body{
font-family: Arial, sans-serif;
font-size: 12px;
color:#000;
}

/* HEADER */

.header{
width:100%;
margin-bottom:10px;
}

.header table{
width:100%;
}

.logo{
width:120px;
text-align:center;
vertical-align:middle;
}

.company{
text-align:center;
}

.company h2{
margin:0;
font-size:18px;
}

.company p{
margin:2px 0;
font-size:12px;
}

/* GARIS */

.line{
border-top:2px solid black;
margin:10px 0 15px;
}

/* JUDUL */

.title{
text-align:center;
font-size:16px;
font-weight:bold;
margin-bottom:10px;
}

/* INFO */

.info{
margin-bottom:10px;
font-size:11px;
}

/* TABLE */

table{
width:100%;
border-collapse:collapse;
}

th, td{
border:1px solid #000;
padding:6px;
text-align:left;
}

th{
background:#f2f2f2;
text-align:center;
}

/* FOOTER */

.footer{
margin-top:30px;
text-align:right;
font-size:11px;
}

</style>
</head>

<body>

<!-- HEADER -->

<div class="header">
<table>
<tr>
<td class="logo" style="text-align:center; vertical-align:middle;">
    <img src="{{ public_path('logo_trakindo.png') }}" style="height:40px;">
</td>

<td class="company">
<h2>PT Trakindo Utama</h2>
<p>Facility Maintenance Department</p>
<p>Jl. Gatot Subroto No. 87, Garuntang, Kec. Teluk Betung Selatan, Kota Bandar Lampung</p>
</td>
</tr>
</table>
</div>

<div class="line"></div>

<!-- TITLE -->

<div class="title">
LAPORAN KERUSAKAN FASILITAS
</div>

<!-- INFO -->

<div class="info">
Tanggal Cetak: {{ date('d M Y') }}
</div>

<!-- TABLE -->

<table>
<thead>
<tr>
<th>No</th>
<th>Nama</th>
<th>Departemen</th>
<th>Lokasi</th>
<th>Kerusakan</th>
<th>Status</th>
</tr>
</thead>

<tbody>

@foreach($laporan as $i => $row)
<tr>
<td>{{ $i+1 }}</td>
<td>{{ $row->nama }}</td>
<td>{{ $row->departemen }}</td>
<td>{{ $row->lokasi }}</td>
<td>{{ $row->kerusakan }}</td>
<td>{{ $row->status }}</td>
</tr>
@endforeach

</tbody>
</table>

<!-- FOOTER -->

<div class="footer">
<p>Dicetak oleh sistem pada {{ date('d/m/Y H:i') }}</p>
</div>

</body>
</html>