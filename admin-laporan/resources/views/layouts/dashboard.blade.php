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

.filter-box {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f8f9fa;
    padding: 10px 12px;
    border-radius: 10px;
    margin-top: 10px;
}

.filter-select {
    border-radius: 6px;
    font-size: 12px;
    padding: 4px 8px;
}

.filter-btn {
    font-size: 12px;
    padding: 3px 9px;
    border-radius: 6px;
}

.filter-modern {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 10px;
    padding-top: 10px;
    border-top: 1px solid #eee;
}

.filter-group {
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-group i {
    font-size: 13px;
    color: #666;
}

.filter-dropdown {
    border: 1px solid #ddd;
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 12px;
    background: #fff;
}

.filter-group .btn {
    height: 25px;          /* 🔥 ini kuncinya */
    padding: 8 12px;       /* biar ga kegedean */
    font-size: 12px;
    display: flex;
    align-items: center;
}

/* CARD */
.card-custom{
    border-radius:12px;
}

/* TABLE */
.table-header{
    font-size:12px;
}

.table-body{
    font-size:13px;
}

.table-row{
    border-bottom:1px solid #f1f1f1;
}

/* AVATAR */
.avatar-circle{
    width:32px;
    height:32px;
    border-radius:50%;
    background:#0d6efd;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:12px;
    font-weight:600;
}

/* ROLE BADGE */
.badge-role{
    padding:5px 10px;
    border-radius:20px;
    font-size:11px;
}

.badge-role.admin{
    background:#e7f1ff;
    color:#0d6efd;
}

.badge-role.user{
    background:#f1f3f5;
    color:#6c757d;
}

/* STATUS */
.badge-status{
    padding:5px 10px;
    border-radius:20px;
    font-size:11px;
}

.badge-status.active{
    background:#e6f7ec;
    color:#28a745;
}

/* BUTTON */
.action-btn{
    border-radius:8px;
    padding:6px 10px;
}

/* EMPTY ICON */
.icon-empty{
    font-size:22px;
}

/* ================= FILTER MODERN ================= */

/* HEIGHT STANDARD */
.filter-wrapper{
    display:flex;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
}

/* SEARCH */
.search-box{
    display:flex;
    align-items:center;
    gap:8px;
    background:#f8f9fa;
    padding:0 12px;
    border-radius:10px;
    height:38px; /* 🔥 FIX HEIGHT */
    min-width:260px;
}

.search-box input{
    border:none;
    background:transparent;
    outline:none;
    font-size:13px;
    width:100%;
}

/* SELECT */
.filter-select{
    height:38px; /* 🔥 SAMAIN */
    padding:0 12px;
    border-radius:10px;
    background:#f8f9fa;
    border:none;
    font-size:13px;
}

/* BUTTON GROUP */
.filter-action{
    display:flex;
    align-items:center;
    gap:8px;
}

/* FILTER BUTTON */
.btn-filter{
    height:38px; /* 🔥 SAMAIN */
    padding:0 16px;
    border-radius:10px;
    border:none;
    background:#0d6efd;
    color:#fff;
    font-size:13px;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* RESET BUTTON */
.btn-reset{
    height:38px; /* 🔥 SAMAIN */
    padding:0 14px;
    border-radius:10px;
    background:#f1f3f5;
    color:#6c757d;
    font-size:13px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
}
.btn-reset:hover{
    background:#e9ecef;
}

.form-control,
.form-select {
    font-size: 13px;
    height: 42px;
    border-radius: 8px;
}

.form-label {
    font-size: 12px;
    font-weight: 500;
    color: #6c757d;
    margin-bottom: 4px;
}

.form-select {
    cursor: pointer;
    padding: 8px 12px;
    background-color: #fff;
    transition: 0.2s;
}

.form-select:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 2px rgba(13,110,253,0.1);
}

.form-control,
.form-select {
    height: 30px !important;
    font-size: 13px;
    padding: 6px 10px;
    border-radius: 8px;
}

.action-btn {
    border-radius: 8px;
    transition: 0.2s;
}

.action-btn:hover {
    background: #f1f3f5;
    transform: translateY(-1px);
}

.action-btn {
    padding: 6px 10px !important;
    border-radius: 8px;
    min-width: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

/* SPACING TABLE */
.table td, .table th{
    padding-top:14px !important;
    padding-bottom:14px !important;
}

.export-group {
    display: flex;
    gap: 6px;
}

.btn-export {
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    color: #fff;
    font-size: 13px;
    transition: 0.2s;
}

.btn-export.excel {
    background: #28a745;
}

.btn-export.pdf {
    background: #dc3545;
}

.btn-export:hover {
    opacity: 0.85;
}

.export-btn {
    padding: 4px 8px;
    border-radius: 6px;
}

/* hover biar modern */
.filter-box:hover {
    background: #f1f3f5;
    transition: 0.2s;
}

.filter-container {
    display: flex;
    justify-content: space-between; /* 🔥 INI KUNCINYA */
    align-items: center;
    background: #f8f9fa;
    padding: 10px 12px;
    border-radius: 10px;
    margin-top: 10px;
}

.filter-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.filter-right {
    display: flex;
    gap: 6px;
}

.filter-select {
    font-size: 12px;
    padding: 4px 8px;
    border-radius: 6px;
}

.filter-btn {
    font-size: 12px;
    padding: 4px 10px;
}

.export-btn {
    padding: 4px 8px;
}

/* BUTTON MODERN */
.action-btn {
    border-radius: 6px;
    padding: 5px 8px;
    transition: all 0.2s ease;
}

/* HOVER EFFECT */
.action-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}

/* BIAR ICON CENTER */
.action-btn i {
    font-size: 12px;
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

.table tbody tr:hover{
    background:#f8f9fa;
    
}

.btn{
    transition: all 0.2s ease;
}

.card h6 {
    font-size: 14px;
    font-weight: 600;
}

.form-label {
    font-size: 12px;
    margin-bottom: 2px;
}

.form-control {
    border-radius: 6px;
}

/* MENU */
.settings-menu {
    background: #fff;
    border-radius: 12px;
    padding: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.menu-item {
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 13px;
    color: #555;
    cursor: pointer;
    margin-bottom: 5px;
}

.menu-item i {
    margin-right: 8px;
}

.menu-item.active {
    background: #2d6cdf;
    color: #fff;
}

/* CARD */
.settings-card {
    background: #fff;
    border-radius: 14px;
    padding: 18px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
}

.settings-card .title {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 15px;
}

/* INPUT */
.input-modern {
    width: 100%;
    padding: 8px 10px;
    font-size: 13px;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    outline: none;
}

.input-modern:focus {
    border-color: #2d6cdf;
}

/* BUTTON */
.btn-save {
    background: #2d6cdf;
    border: none;
    color: #fff;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 13px;
}

.btn-danger-modern {
    background: #e74c3c;
    border: none;
    color: #fff;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 13px;
}

.settings-card {
    border: 1px solid #f1f1f1;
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

    <!-- SIDEBAR (LANGSUNG DI SINI, TIDAK DIPISAH) -->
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
            
            @yield('content') <!-- 🔥 INI KUNCI -->

        </div>
    </div>

</div>

</body>
</html>