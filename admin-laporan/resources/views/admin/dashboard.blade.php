<!DOCTYPE html>
<html>

<head>

<link rel="icon" type="image/png" href="{{ asset('TU_R.png') }}">
<title>Dashboard Admin</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

.biaya-wrapper {
    display: flex;
    justify-content: center;
    margin-bottom: 6px;
}

.biaya-input {
    width: 120px !important;
    font-size: 12px;
    padding: 4px;
    height: 28px;
    text-align: center;
}

.small-box h3 {
    font-size: 20px !important;
    font-weight: 600 !important;
    margin-bottom: 12px !important; /* 🔥 ini yang bikin jarak */
}

.small-box p {
    font-size: 12px !important;
    margin-top: 6px !important;
}

/* GLOBAL FONT */
body {
    font-size: 13px;
}

/* TITLE */
h1, h2, h3, h4 {
    font-size: 18px;
}

h5 {
    font-size: 15px;
}

/* CARD ANGKA (dashboard atas) */
.small-box h3 {
    font-size: 20px !important;
    font-weight: 600;
}

.small-box p {
    font-size: 12px;
    margin: 0;
}

/* TABLE */
.table th {
    font-size: 12px;
    font-weight: 600;
}

.table td {
    font-size: 13px;
}

/* BUTTON */
.btn {
    font-size: 12px;
    padding: 5px 10px;
}

/* INPUT FILTER */
input[type="date"] {
    font-size: 12px;
    padding: 5px;
}

body{
background:#e5e5e5;
font-family:'Segoe UI',sans-serif;
font-size:14px;
}

.content-wrapper{
padding:25px;
}

/* SIDEBAR MODERN */

.main-sidebar{
background: linear-gradient(180deg, #0f172a, #020617);
border-right: 1px solid #1e293b;
overflow: hidden;
}

/* logo */
.brand-link{
border-bottom:1px solid #1e293b;
padding:18px;
background:#020617;
}

/* menu */
.nav-sidebar .nav-link{
display:flex;
align-items:center;
gap:12px;
margin:6px 12px;
padding:10px 14px;
border-radius:10px;
color:#cbd5f5;
font-size:14px;
transition:all 0.25s ease;
}

/* icon */
.nav-sidebar .nav-link i{
font-size:16px;
width:20px;
text-align:center;
}

/* hover */
.nav-sidebar .nav-link:hover{
background:rgba(255,255,255,0.05);
color:#fff;
transform:translateX(3px);
}

/* active */
.nav-sidebar .nav-link.active{
background:linear-gradient(90deg,#ffc107,#ffb300);
color:black !important;
font-weight:600;
}

/* garis kiri active */
.nav-sidebar .nav-link.active::before{
content:"";
position:absolute;
left:-12px;
top:0;
height:100%;
width:4px;
background:#ffc107;
border-radius:0 4px 4px 0;
}

/* footer */
.sidebar-footer{
margin-top:auto;
padding:16px 12px 20px;
border-top:1px solid rgba(255,255,255,0.1);
color:#ccc;
position:relative;
transform: translateY(-25px);
}

.sidebar-footer a{
text-decoration:none;
color:#ccc;
font-size:13px;
}

.sidebar-footer a:hover{
color:#fff;
}

.sidebar-footer .dropdown-menu{
background:#1a1a1a;
border:none;
border-radius:8px;
padding:5px;
}

.sidebar-footer .dropdown-item{
color:#ccc;
font-size:13px;
border-radius:6px;
}

.sidebar-footer .dropdown-item:hover{
background:rgba(255,255,255,0.08);
color:#fff;
}

.sidebar-footer .dropdown-item.text-danger{
color:#ff4d4d;
}

/* text */
.nav-sidebar .nav-link span{
flex:1;
}

/* HEADER */

.main-header{
background:#f4f4f4;
border-bottom:1px solid #ccc;
}

/* STAT CARD */

.small-box{
height:90px;
border-radius:12px;
display:flex;
align-items:center;
justify-content:space-between;
padding:15px 20px;
box-shadow:0 2px 6px rgba(0,0,0,0.05);
}

.small-box h3{
font-size:34px;
font-weight:700;
margin:0;
}

.small-box p{
margin:0;
font-weight:500;
}

.small-box i{
font-size:40px;
opacity:0.6;
}

.bg-total{background:#ffc107;color:black;}
.bg-pending{background:#d6d6d6;}
.bg-proses{background:#3aa6b9;color:white;}
.bg-selesai{background:#53c653;color:white;}

/* CARD */

.card{
border-radius:12px;
border:1px solid #dcdcdc;
box-shadow:0 2px 6px rgba(0,0,0,0.05);
}

.card-header{
background:#efefef;
font-weight:600;
}

/* CHART */

.chart-card{
height:320px;
}

.chart-body{
height:260px;
}

.chart-body canvas{
height:100% !important;
width:100% !important;
}

.pie-card{
height:320px;
}

.pie-body{
height:260px;
display:flex;
align-items:center;
justify-content:center;
}

/* FILTER */

.filter-card{
background:#f2f2f2;
border-radius:12px;
padding:14px 18px;
border:1px solid #dcdcdc;
box-shadow:0 2px 6px rgba(0,0,0,0.05);
margin-top:5px;
}

.filter-card .row{
align-items:center;
}

.filter-card .form-control{
height:36px;
font-size:13px;
border-radius:6px;
}

/* BUTTON GLOBAL */

.btn-filter,
.btn-excel,
.btn-pdf{
height:36px;
font-size:13px;
font-weight:600;
display:flex;
align-items:center;
justify-content:center;
gap:6px;
border-radius:6px;
}

/* FILTER BUTTON */

.btn-filter{
background:#0d6efd;
color:white;
border:none;
}

.btn-filter:hover{
background:#0b5ed7;
}

/* EXCEL */

.btn-excel{
background:#28a745;
color:white;
border:none;
}

.btn-excel:hover{
background:#218838;
}

/* PDF */

.btn-pdf{
background:#dc3545;
color:white;
border:none;
}

.btn-pdf:hover{
background:#bb2d3b;
}

/* TABLE */

.table thead{
background:#dcdcdc;
}

.table td{
vertical-align:middle;
height:48px;
}

/* STATUS CENTER */
td.text-center{
text-align:center;
}

/* DROPDOWN */
.status-dropdown{
min-width:130px;
text-align:center;
text-align-last:center;
border:none;
border-radius:6px;
padding:5px 8px;
font-size:12px;
font-weight:600;
color:white;
}

/* WARNA STATUS */
/* Pending = Abu */
.status-pending{
background:#6c757d;
}

/* Proses = Biru */
.status-proses{
background:#0d6efd;
}

/* Selesai = Hijau */
.status-selesai{
background:#28a745;
}

/* SIDEBAR FOOTER */

.sidebar{
display:flex;
flex-direction:column;
height:100vh;
}

.sidebar-footer{
margin-top:auto;
padding:14px;
border-top:1px solid #1a1a1a;
text-align:center;
font-size:13px;
color:#888;
}

/* BADGE STYLE */
.status-badge{
    border:none;
    border-radius:20px;
    padding:6px 14px;
    font-size:12px;
    font-weight:600;
    cursor:pointer;
    color:white;
    min-width:120px;
}

/* WARNA */
.badge-selesai{
    background:#28a745;
}

.badge-pending{
    background:#6c757d;
}

.badge-proses{
    background:#007bff;
}

.badge-selesai{
    cursor:not-allowed;
    opacity:0.85;
}

/* HOVER EFFECT */
.status-badge:hover{
    opacity:0.9;
    transform:scale(1.05);
    transition:0.2s;
}

</style>

</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">



<!-- SIDEBAR -->

<aside class="main-sidebar elevation-4">

<!-- LOGO -->
<a class="brand-link text-center d-flex align-items-center justify-content-center">
<img src="{{ asset('logo_trakindo.png') }}" style="height:40px">
</a>

<div class="sidebar">

<nav class="mt-3">

<ul class="nav nav-sidebar flex-column">

<!-- DASHBOARD -->
<li class="nav-item">
    <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
        <i class="nav-icon fas fa-chart-line"></i>
        <span>Dashboard</span>
    </a>
</li>


<!-- ===== MANAJEMEN ===== -->
<li class="nav-header text-uppercase text-muted px-3 mt-3">Manajemen</li>

<li class="nav-item">
    <a href="/users" class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-users"></i>
        <span>User Management</span>
    </a>
</li>


<!-- ===== ANALITIK ===== -->
<li class="nav-header text-uppercase text-muted px-3 mt-3">Analitik</li>

<li class="nav-item">
    <a href="{{ route('laporan.biaya') }}" 
       class="nav-link {{ request()->is('laporan-biaya') ? 'active' : '' }}">
        <i class="nav-icon fas fa-coins"></i>
        <span>Laporan Biaya</span>
    </a>
</li>


<!-- ===== PENGATURAN ===== -->
<li class="nav-header text-uppercase text-muted px-3 mt-3">Pengaturan</li>

<li class="nav-item">
    <a href="/settings" class="nav-link">
        <i class="nav-icon fas fa-cog"></i>
        <span>Settings</span>
    </a>
</li>

</ul>

</nav>

<!-- FOOTER -->
<div class="sidebar-footer dropdown">

<a href="#" class="d-flex align-items-center justify-content-between text-white w-100"
   data-bs-toggle="dropdown">

    <div class="d-flex align-items-center gap-2">
        <span>Hi, {{ Auth::user()->name }}</span>
    </div>

    <i class="fas fa-ellipsis-v"></i>

</a>

<ul class="dropdown-menu dropdown-menu-end w-100">

    

    <li>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item text-danger">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    </li>

</ul>

</div>

</div>

</aside>

<!-- CONTENT -->

<div class="content-wrapper">

<div class="container-fluid">

<h5 class="mb-4">Facility Maintenance Dashboard</h5>

<!-- STAT CARD -->

<div class="row mb-0">

<div class="col-md-3">
<div class="small-box bg-total">
<div>
<h3>{{ $laporan->count() }}</h3>
<p>Total Laporan</p>
</div>
<i class="fas fa-layer-group"></i>
</div>
</div>

<div class="col-md-3">
<div class="small-box bg-pending">
<div>
<h3>{{ $laporan->where('status','Pending')->count() }}</h3>
<p>Pending</p>
</div>
<i class="fas fa-clock"></i>
</div>
</div>

<div class="col-md-3">
<div class="small-box bg-proses">
<div>
<h3>{{ $laporan->where('status','Proses')->count() }}</h3>
<p>Diproses</p>
</div>
<i class="fas fa-tools"></i>
</div>
</div>

<div class="col-md-3">
<div class="small-box bg-selesai">
<div>
<h3>{{ $laporan->where('status','Selesai')->count() }}</h3>
<p>Selesai</p>
</div>
<i class="fas fa-check"></i>
</div>
</div>

</div>

<!-- CHART -->

<div class="row mb-0">

<div class="col-lg-8">

<div class="card chart-card">

<div class="card-header">
Grafik Laporan Bulanan
</div>

<div class="card-body chart-body">
<canvas id="laporanChart"></canvas>
</div>

</div>

</div>

<div class="col-lg-4">

<div class="card pie-card">

<div class="card-header">
Laporan Berdasarkan Departemen
</div>

<div class="card-body pie-body">
<canvas id="departemenChart"></canvas>
</div>

</div>

</div>

</div>

<!-- FILTER -->

<div class="row mb-3">

<div class="col-lg-12">

<div class="filter-card">

<form method="GET" action="{{ route('dashboard') }}">

<div class="row align-items-center g-2">

<div class="col-md-3">
<input type="date" name="tanggal_awal" class="form-control">
</div>

<div class="col-md-3">
<input type="date" name="tanggal_akhir" class="form-control">
</div>

<div class="col-md-2">
<button class="btn btn-filter w-100">
<i class="fas fa-filter"></i> Filter
</button>
</div>

<div class="col-md-2">
<a href="{{ route('laporan.export', array_merge(request()->query(), ['type' => 'excel'])) }}" class="btn btn-excel w-100">
<i class="fas fa-file-excel"></i> Excel
</a>
</div>

<div class="col-md-2">
<a href="{{ route('laporan.export', array_merge(request()->query(), ['type' => 'pdf'])) }}" class="btn btn-pdf w-100">
<i class="fas fa-file-pdf"></i> PDF
</a>
</div>

</div>

</form>

</div>

</div>

</div>

<!-- TABLE -->
 

<div class="card">

<div class="card-body p-0">

<div class="table-responsive">

<table class="table table-hover mb-0">

<thead>
<tr>
<th style="width:60px">No</th>
<th>Nama</th>
<th>Departemen</th>
<th>Lokasi</th>
<th>Kerusakan</th>
<th>Tanggal</th>
<th style="width:160px; text-align:center;">Status</th>
<th style="width:80px">Bukti</th>
</tr>
</thead>

<tbody>

@foreach($laporan as $row)

<tr>

<td>{{ $loop->iteration }}</td>
<td>{{ $row->nama }}</td>
<td>{{ $row->departemen }}</td>
<td>{{ $row->lokasi }}</td>
<td>{{ $row->kerusakan }}</td>

<td>
    {{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d M Y') }}
</td>


<td style="text-align:center; vertical-align:middle;">

    <div style="display:flex; justify-content:center;">

        @if($row->status == 'Selesai')

            <!-- ❌ TIDAK BISA DIKLIK -->
            <span class="status-badge badge-selesai">
                Selesai
            </span>

        @else

            <!-- ✅ MASIH BISA DIUPDATE -->
            <form action="{{ route('laporan.update',$row->id) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- STATUS -->
    <input type="hidden" name="status" value="
        {{ $row->status == 'Pending' ? 'Proses' : 'Selesai' }}
    ">

    @if($row->status == 'Proses')
<div class="biaya-wrapper">

    <input type="number" name="biaya"
        class="form-control form-control-sm biaya-input text-center"
        placeholder="">

</div>
@endif

    <!-- BUTTON -->
    <button type="submit"
        class="status-badge
        {{ $row->status == 'Pending' ? 'badge-pending' : '' }}
        {{ $row->status == 'Proses' ? 'badge-proses' : '' }}">

        {{ $row->status == 'Proses' ? 'Selesaikan' : 'Proses' }}

    </button>

</form>

        @endif

    </div>

</td>

<td>

@if($row->bukti)

<button class="btn btn-sm btn-primary"
data-bs-toggle="modal"
data-bs-target="#previewModal"
onclick="previewImage('http://127.0.0.1:8000/storage/{{ $row->bukti }}')"">

<i class="fas fa-image"></i>

</button>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

</div>

</div>

<!-- MODAL -->

<div class="modal fade" id="previewModal">

<div class="modal-dialog modal-lg modal-dialog-centered">

<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Preview Bukti</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body text-center">
<img id="previewImg" style="max-width:100%; border-radius:10px;">
</div>

</div>

</div>

</div>

<script>

function previewImage(src){
    document.getElementById('previewImg').src = src;
}

/* DATA DARI LARAVEL */

const grafikBulanan = @json($grafikBulanan);
const departemenLabels = @json(array_keys($chartDepartemen));
const departemenData = @json(array_values($chartDepartemen));


/* BAR CHART */

const laporanChart = document.getElementById('laporanChart');

if(laporanChart){

    new Chart(laporanChart,{
        type:'bar',
        data:{
            labels:['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            datasets:[{
                label:'Jumlah Laporan',
                data:grafikBulanan,
                backgroundColor:'#ffc107',
                borderRadius:6
            }]
        },
        options:{
            responsive:true,
            maintainAspectRatio:false,
            plugins:{
                legend:{display:false}
            },
            scales:{
                x:{grid:{display:false}},
                y:{
                    beginAtZero:true,
                    ticks:{
                        precision:0
                    }
                }
            }
        }
    });

}


/* PIE CHART */

const departemenChart = document.getElementById('departemenChart');

if(departemenChart){

    new Chart(departemenChart,{
        type:'pie',
        data:{
            labels:departemenLabels,
            datasets:[{
                data:departemenData,
                backgroundColor:[
                    '#ffc107',
                    '#17a2b8',
                    '#28a745',
                    '#6c757d',
                    '#ff6384',
                    '#36a2eb'
                ]
            }]
        },
        options:{
            responsive:true,
            plugins:{
                legend:{
                    position:'bottom'
                }
            }
        }
    });

}

</script>

</body>
</html>