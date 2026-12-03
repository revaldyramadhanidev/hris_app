<?php
include 'config/koneksi.php';

if(isset($_SESSION['login'])){

    if($_SESSION['role'] == 'karyawan'){

        header("Location:pages/dashboard_karyawan.php");
        exit;

    }else{

        header("Location:index.php");
        exit;

    }

}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Login HRIS</title>

    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        *{
            font-family:'Poppins', sans-serif;
        }

        body{
            min-height:100vh;
            margin:0;
            display:flex;
            align-items:center;
            justify-content:center;
            background:
                radial-gradient(circle at top left, rgba(59,130,246,0.9), transparent 35%),
                radial-gradient(circle at bottom right, rgba(14,165,233,0.8), transparent 35%),
                linear-gradient(135deg,#020617,#0f172a,#1e3a8a);
            overflow:hidden;
        }

        .login-wrapper{
            width:100%;
            max-width:1050px;
            padding:30px;
            display:grid;
            grid-template-columns:1.1fr 0.9fr;
            gap:30px;
            align-items:center;
        }

        .hero-box{
            color:white;
            padding:40px;
        }

        .hero-badge{
            display:inline-flex;
            align-items:center;
            gap:10px;
            padding:10px 18px;
            border-radius:999px;
            background:rgba(255,255,255,0.12);
            border:1px solid rgba(255,255,255,0.18);
            backdrop-filter:blur(12px);
            margin-bottom:25px;
        }

        .hero-box h1{
            font-size:52px;
            font-weight:700;
            line-height:1.15;
            margin-bottom:20px;
        }

        .hero-box p{
            color:#cbd5e1;
            font-size:17px;
            max-width:520px;
        }

        .feature-list{
            margin-top:30px;
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:14px;
        }

        .feature-item{
            background:rgba(255,255,255,0.10);
            border:1px solid rgba(255,255,255,0.15);
            border-radius:18px;
            padding:16px;
            color:#e5e7eb;
        }

        .feature-item i{
            color:#38bdf8;
            margin-right:8px;
        }

        .login-card{
            background:rgba(255,255,255,0.14);
            border:1px solid rgba(255,255,255,0.22);
            backdrop-filter:blur(22px);
            border-radius:28px;
            padding:40px;
            box-shadow:0 25px 60px rgba(0,0,0,0.35);
            color:white;
        }

        .logo-circle{
            width:78px;
            height:78px;
            border-radius:24px;
            background:linear-gradient(135deg,#2563eb,#38bdf8);
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0 auto 20px;
            font-size:34px;
            box-shadow:0 15px 30px rgba(37,99,235,0.45);
        }

        .login-card h2{
            font-weight:700;
            text-align:center;
            margin-bottom:5px;
        }

        .login-card .subtitle{
            text-align:center;
            color:#dbeafe;
            margin-bottom:30px;
        }

        .form-label{
            color:#e5e7eb;
            font-weight:500;
        }

        .input-group-text{
            background:rgba(255,255,255,0.15);
            border:1px solid rgba(255,255,255,0.20);
            color:white;
            border-radius:14px 0 0 14px;
        }

        .form-control{
            height:52px;
            background:rgba(255,255,255,0.13);
            border:1px solid rgba(255,255,255,0.20);
            color:white;
            border-radius:0 14px 14px 0;
        }

        .form-control::placeholder{
            color:#cbd5e1;
        }

        .form-control:focus{
            background:rgba(255,255,255,0.18);
            color:white;
            border-color:#38bdf8;
            box-shadow:0 0 0 4px rgba(56,189,248,0.18);
        }

        .btn-login{
            height:52px;
            border:none;
            border-radius:16px;
            background:linear-gradient(135deg,#2563eb,#38bdf8);
            color:white;
            font-weight:700;
            letter-spacing:0.3px;
            transition:0.3s;
            box-shadow:0 12px 25px rgba(37,99,235,0.35);
        }

        .btn-login:hover{
            transform:translateY(-3px);
            box-shadow:0 18px 35px rgba(37,99,235,0.5);
            color:white;
        }

        .alert{
            border-radius:16px;
            border:none;
        }

        .copyright{
            text-align:center;
            margin-top:25px;
            color:#cbd5e1;
            font-size:13px;
        }

        .password-toggle{
            cursor:pointer;
            background:rgba(255,255,255,0.13);
            border:1px solid rgba(255,255,255,0.20);
            color:white;
            border-radius:0 14px 14px 0;
        }

        .password-input{
            border-radius:0 !important;
        }

        @media(max-width:900px){

            .login-wrapper{
                grid-template-columns:1fr;
            }

            .hero-box{
                display:none;
            }

        }

    </style>

</head>
<body>

<div class="login-wrapper">

    <div class="hero-box">

        <div class="hero-badge">
            <i class="fa-solid fa-shield-halved"></i>
            Sistem Informasi SDM
        </div>

        <h1>
            Kelola HRIS<br>
            Lebih Cepat & Modern
        </h1>

        <p>
            Sistem absensi, penggajian, cuti, rekap bulanan, dan dashboard karyawan dalam satu aplikasi.
        </p>

        <div class="feature-list">

            <div class="feature-item">
                <i class="fa-solid fa-calendar-check"></i>
                Absensi Otomatis
            </div>

            <div class="feature-item">
                <i class="fa-solid fa-money-bill-wave"></i>
                Penggajian
            </div>

            <div class="feature-item">
                <i class="fa-solid fa-chart-column"></i>
                Rekap Bulanan
            </div>

            <div class="feature-item">
                <i class="fa-solid fa-users"></i>
                Data Karyawan
            </div>

        </div>

    </div>

    <div class="login-card">

        <div class="logo-circle">
            <i class="fa-solid fa-building-user"></i>
        </div>

        <h2>
            HRIS LOGIN
        </h2>

        <div class="subtitle">
            Masuk ke sistem HRIS
        </div>

        <?php if(isset($_GET['error'])){ ?>

            <div class="alert alert-danger alert-dismissible fade show">

                <?php

                if($_GET['error'] == 'username'){

                    echo "Username tidak ditemukan!";

                }elseif($_GET['error'] == 'password'){

                    echo "Password salah!";

                }elseif($_GET['error'] == 'nonaktif'){

                    echo "Akun kamu sedang nonaktif. Hubungi admin!";

                }elseif($_GET['error'] == 'karyawan'){

                    echo "Akun belum terhubung ke data karyawan!";

                }else{

                    echo "Terjadi kesalahan login!";

                }

                ?>

                <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>

            </div>

        <?php } ?>

        <form action="proses/login_proses.php" method="POST" id="formLogin">

            <div class="mb-3">

                <label class="form-label">
                    Username / Email
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="fa-solid fa-user"></i>
                    </span>

                    <input
                    type="text"
                    name="username"
                    id="loginInput"
                    class="form-control"
                    placeholder="Masukkan username atau email"
                    required>

                </div>

                <div
                id="loginError"
                class="text-danger mt-1"
                style="display:none;font-size:13px;">

                    Format email harus menggunakan @gmail.com

                </div>

                <small class="text-light opacity-75">
                    Login menggunakan username atau alamat email.
                </small>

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
                    class="form-control password-input"
                    placeholder="Masukkan password"
                    required>

                    <span class="input-group-text password-toggle"
                    onclick="togglePassword()">

                        <i class="fa-solid fa-eye" id="iconPassword"></i>

                    </span>

                </div>

            </div>

            <button class="btn btn-login w-100" id="btnLogin">

                Login Sekarang

            </button>

        </form>

        <div class="copyright">

            HRIS APP © <?= date('Y') ?> | Developed by RRSPW

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

function togglePassword(){

    const password = document.getElementById('password');
    const icon = document.getElementById('iconPassword');

    if(password.type === 'password'){

        password.type = 'text';

        icon.classList.remove('fa-eye');

        icon.classList.add('fa-eye-slash');

    }else{

        password.type = 'password';

        icon.classList.remove('fa-eye-slash');

        icon.classList.add('fa-eye');

    }

}


const formLogin = document.getElementById('formLogin');
const loginInput = document.getElementById('loginInput');
const loginError = document.getElementById('loginError');
const btnLogin = document.getElementById('btnLogin');

function validasiLoginInput(){

    const value = loginInput.value.trim();

    const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Kalau kosong, biarkan required HTML yang menangani
    if(value === ''){

        loginInput.classList.remove('is-valid');
        loginInput.classList.remove('is-invalid');
        loginError.style.display = 'none';
        btnLogin.disabled = false;

        return true;

    }

    // Kalau user mengetik email, wajib @gmail.com
    if(value.includes('@')){

        if(regexGmail.test(value)){

            loginInput.classList.remove('is-invalid');
            loginInput.classList.add('is-valid');
            loginError.style.display = 'none';
            btnLogin.disabled = false;

            return true;

        }else{

            loginInput.classList.remove('is-valid');
            loginInput.classList.add('is-invalid');
            loginError.style.display = 'block';
            btnLogin.disabled = true;

            return false;

        }

    }

    // Kalau bukan email, anggap username biasa dan boleh login
    loginInput.classList.remove('is-invalid');
    loginInput.classList.remove('is-valid');
    loginError.style.display = 'none';
    btnLogin.disabled = false;

    return true;

}

if(loginInput){

    loginInput.addEventListener('input', function(){

        validasiLoginInput();

    });

}

if(formLogin){

    formLogin.addEventListener('submit', function(e){

        if(!validasiLoginInput()){

            e.preventDefault();

            alert('Kalau login memakai email, gunakan format @gmail.com');

            return false;

        }

    });

}

</script>

</body>
</html>