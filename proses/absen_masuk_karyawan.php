<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

if($_SESSION['role'] != 'karyawan'){

    header("Location:../index.php");
    exit;

}

date_default_timezone_set('Asia/Jakarta');

$karyawan_id = $_SESSION['karyawan_id'];

$tanggal = date('Y-m-d');
$jam = date('H:i:s');

$cek = mysqli_query($conn,

"SELECT * FROM absensi
WHERE karyawan_id='$karyawan_id'
AND tanggal='$tanggal'"

);

if(mysqli_num_rows($cek) > 0){

    echo "
    <script>
        alert('Anda sudah absen hari ini!');
        window.location='../pages/dashboard_karyawan.php';
    </script>
    ";

    exit;

}

/* STATUS TELAT */

if($jam > '08:00:00'){

    $status = 'Terlambat';

}else{

    $status = 'Hadir';

}

/* SHIFT */

if($jam >= '07:00:00' && $jam <= '15:00:00'){

    $shift = 'Shift 1';

}elseif($jam >= '15:00:01' && $jam <= '23:00:00'){

    $shift = 'Shift 2';

}else{

    $shift = 'Shift 3';

}

$insert = mysqli_query($conn,

"INSERT INTO absensi(

    karyawan_id,
    tanggal,
    jam_masuk,
    status,
    shift

) VALUES (

    '$karyawan_id',
    '$tanggal',
    '$jam',
    '$status',
    '$shift'

)"

);

if($insert){

    header("Location:../pages/dashboard_karyawan.php");
    exit;

}else{

    die(mysqli_error($conn));

}

?>