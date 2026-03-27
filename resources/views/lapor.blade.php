<!DOCTYPE html>
<html>
<head>

<link rel="icon" type="image/png" href="{{ asset('TU_R.png') }}">

<title>Laporan Kerusakan Fasilitas</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#0f0f0f;
margin:0;
padding:0;
}

/* container */
.wrapper{
max-width:420px;
margin:auto;
padding:30px 20px;
}

/* logo */
.logo{
width:130px;
display:block;
margin:auto;
margin-bottom:12px;
}

/* title */
.title{
text-align:center;
color:#fff;
font-size:16px;
font-weight:500;
margin-bottom:30px;
}

/* form card */
.card{
background:#ffffff;
padding:25px;
border-radius:18px;
box-shadow:0 15px 30px rgba(0,0,0,0.4);
}

/* label */
label{
font-size:13px;
font-weight:600;
margin-bottom:6px;
display:block;
}

/* input */
.input{
width:100%;
padding:12px 14px;
border-radius:12px;
border:2px solid #eee;
outline:none;
transition:0.25s;
margin-bottom:18px;
font-size:14px;
}

.input:focus{
border-color:#ffcc00;
box-shadow:0 0 0 3px rgba(255,204,0,0.25);
}

/* upload */
.file{
margin-bottom:20px;
}

/* button */
.button{
width:100%;
padding:13px;
border:none;
border-radius:14px;
background:#ffcc00;
color:#000;
font-weight:600;
font-size:15px;
cursor:pointer;
transition:0.25s;
}

.button:hover{
background:#e6b800;
transform:translateY(-1px);
box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

.success{
background:#d4edda;
padding:10px;
border-radius:10px;
margin-bottom:15px;
font-size:14px;
}

</style>

</head>

<body>

<div class="wrapper">

<img src="{{ asset('logo_trakindo.png') }}" class="logo">

<div class="title">
Form Laporan Kerusakan Area Office<br>
PT. Trakindo Utama Bandar Lampung
</div>

<div class="card">

@if(session('success'))
<div class="success">
{{ session('success') }}
</div>
@endif

<form method="POST" action="/lapor" enctype="multipart/form-data">

@csrf

<label>Nama</label>
<input type="text" name="nama" class="input" required>

<label>Email</label>
<input type="email" name="email" class="input" required>

<label>Departemen</label>
<select name="departemen" class="input" required>
<option value="">Pilih Departemen</option>
<option>Service</option>
<option>Branch Office</option>
<option>General Affair (GA)</option>
<option>Sales</option>
<option>Warehouse</option>
<option>Satpam</option>
<option>Cleaning Service</option>
</select>

<label>Lokasi</label>
<input type="text" name="lokasi" class="input" required>

<label>Kerusakan</label>
<input type="text" name="kerusakan" class="input" required>

<label>Deskripsi</label>
<textarea name="deskripsi" class="input" required></textarea>

<label>Bukti Foto / Video</label>
<input type="file" name="bukti" class="file">

<button class="button">
Submit Laporan
</button>

</form>

</div>

</div>

</body>
</html>