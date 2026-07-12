<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Apotik</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{

    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    background:url('/img/apotek.jpg') no-repeat center center;
    background-size:cover;

    font-family:Arial, Helvetica, sans-serif;

}

body::before{

    content:'';

    position:absolute;

    top:0;
    left:0;

    width:100%;
    height:100%;

    background:rgba(0,0,0,.45);

}

.login-box{

    position:relative;

    width:430px;

    background:rgba(255,255,255,.15);

    backdrop-filter:blur(12px);

    border-radius:20px;

    padding:35px;

    color:white;

    box-shadow:0 15px 35px rgba(0,0,0,.5);

    animation:muncul .6s;

}

@keyframes muncul{

from{

opacity:0;
transform:translateY(-40px);

}

to{

opacity:1;
transform:translateY(0);

}

}

.logo{

font-size:55px;
text-align:center;
color:#22c55e;

}

.judul{

text-align:center;
font-weight:bold;
font-size:30px;
margin-top:10px;

}

.sub{

text-align:center;
color:#ddd;
margin-bottom:30px;

}

.form-label{

font-weight:bold;

}

.input-group-text{

background:#22c55e;
color:white;
border:none;

}

.form-control{

background:rgba(255,255,255,.2);
border:none;
color:white;

}

.form-control::placeholder{

color:#ddd;

}

.form-control:focus{

background:rgba(255,255,255,.3);
color:white;

box-shadow:none;

}

.btn-login{

background:#16a34a;
border:none;

font-weight:bold;

padding:12px;

border-radius:50px;

transition:.3s;

}

.btn-login:hover{

background:#15803d;

transform:translateY(-2px);

}

.footer{

margin-top:20px;

text-align:center;

font-size:13px;

color:#ddd;

}

</style>

</head>

<body>

<div class="login-box">

<div class="logo">

<i class="fa-solid fa-capsules"></i>

</div>

<div class="judul">

Apotik Online

</div>

<div class="sub">

Silakan login untuk melanjutkan

</div>

<form method="POST" action="/login">

@csrf

<div class="mb-3">

<label class="form-label">

Email

</label>

<div class="input-group">

<span class="input-group-text">

<i class="fa-solid fa-envelope"></i>

</span>

<input
type="email"
name="email"
class="form-control"
placeholder="Masukkan email"
required>

</div>

</div>

<div class="mb-4">

<label class="form-label">

Password

</label>

<div class="input-group">

<span class="input-group-text">

<i class="fa-solid fa-lock"></i>

</span>

<input
type="password"
name="password"
id="password"
class="form-control"
placeholder="Masukkan password"
required>

<button
type="button"
class="btn btn-light"
onclick="lihatPassword()">

<i class="fa-solid fa-eye"></i>

</button>

</div>

</div>

<button class="btn btn-login w-100">

<i class="fa-solid fa-right-to-bracket"></i>

Login

</button>

</form>

<div class="footer">

© 2026 Sistem Informasi Apotik Online

</div>

</div>

<script>

function lihatPassword(){

let x=document.getElementById("password");

if(x.type==="password"){

x.type="text";

}else{

x.type="password";

}

}

</script>

</body>

</html>