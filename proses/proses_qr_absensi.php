<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    exit;

}

if($_SESSION['role'] != 'karyawan'){

    echo "
    <div class='alert alert-danger'>
        Hanya karyawan yang bisa absen lewat QR!
    </div>
    ";

    exit;

}

date_default_timezone_set('Asia/Jakarta');

$token = isset($_POST['token']) ? $_POST['token'] : '';

$tokenHariIni =
"ABSEN-" .
date('Y-m-d');

if($token != $tokenHariIni){

    echo "
    <div class='alert alert-danger'>
        QR tidak valid atau sudah kadaluarsa!
    </div>
    ";

    exit;

}

$karyawan_id = $_SESSION['karyawan_id'];

$tanggal = date('Y-m-d');

$jam = date('H:i:s');

// CEK SUDAH ABSEN HARI INI

$cek = mysqli_query($conn,

"SELECT * FROM absensi
WHERE karyawan_id='$karyawan_id'
AND tanggal='$tanggal'"

);

if(mysqli_num_rows($cek) > 0){

    echo "
    <div class='alert alert-warning'>
        Kamu sudah absen hari ini!
    </div>
    ";

    exit;

}

// STATUS TELAT

if($jam > '08:00:00'){

    $status = 'Terlambat';

}else{

    $status = 'Hadir';

}

// SHIFT
// Shift 1: 07:00 - 14:59
// Shift 2: 15:00 - 22:59
// Shift 3: 23:00 - 06:59

if($jam >= '07:00:00' && $jam <= '14:59:59'){

    $shift = 'Shift 1';

}elseif($jam >= '15:00:00' && $jam <= '22:59:59'){

    $shift = 'Shift 2';

}else{

    $shift = 'Shift 3';

}

// INSERT ABSENSI

$insert = mysqli_query($conn,

"INSERT INTO absensi(
    karyawan_id,
    tanggal,
    jam_masuk,
    status,
    shift
)

VALUES(
    '$karyawan_id',
    '$tanggal',
    '$jam',
    '$status',
    '$shift'
)"

);

if($insert){

    echo "
    <div class='alert alert-success'>
        Absensi berhasil!<br>
        Jam Masuk: <b>$jam</b><br>
        Status: <b>$status</b><br>
        Shift: <b>$shift</b>
        <br><br>
        <a href='../pages/dashboard_karyawan.php' class='btn btn-success btn-sm'>
            Kembali ke Dashboard
        </a>
    </div>
    ";

}else{

    echo "
    <div class='alert alert-danger'>
        Gagal menyimpan absensi: ".mysqli_error($conn)."
    </div>
    ";

}

?>