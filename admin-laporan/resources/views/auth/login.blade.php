<!DOCTYPE html>
<html>
<head>

<link rel="icon" type="image/png" href="{{ asset('TU_R.png') }}">

<title>Login Admin - Trakindo Facility System</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
margin:0;
background:url("{{ asset('images/background_tu.jpg') }}");
background-size:cover;
background-position:center;
background-repeat:no-repeat;
height:100vh;
display:flex;
align-items:center;
justify-content:center;
}

.login-box{

background:white;
padding:40px;
border-radius:15px;
width:350px;
box-shadow:0 20px 40px rgba(0,0,0,0.3);

}

.logo{

display:block;
margin:auto;
width:120px;
margin-bottom:15px;

}

.title{

text-align:center;
font-weight:600;
margin-bottom:25px;

}

.input{

width:100%;
padding:12px;
border-radius:8px;
border:1px solid #ddd;
margin-bottom:15px;
font-size:14px;

}

.input:focus{

border-color:#ffcc00;
outline:none;

}

.button{

width:100%;
padding:12px;
border:none;
border-radius:8px;
background:#ffcc00;
font-weight:600;
cursor:pointer;

}

.button:hover{

background:#e6b800;

}

.footer{

text-align:center;
font-size:12px;
margin-top:15px;
color:#666;

}

</style>

</head>

<body>

<div class="login-box">

<img src="{{ asset('logo_trakindo.png') }}" class="logo">

<div class="title">
Admin Login<br>
Trakindo Facility System
</div>

<form method="POST" action="{{ route('login') }}">

@csrf

<input type="email" name="email" placeholder="Email" class="input" required>

<input type="password" name="password" placeholder="Password" class="input" required>

<button class="button">
Login
</button>

</form>

<div class="footer">
Facility Maintenance Reporting System
</div>

</div>

</body>
</html>