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

if(mysqli_num_rows($cek) == 0){

    echo "
    <script>
        alert('Anda belum absen masuk!');
        window.location='../pages/dashboard_karyawan.php';
    </script>
    ";

    exit;

}

$data = mysqli_fetch_array($cek);

if($data['jam_pulang'] != NULL){

    echo "
    <script>
        alert('Anda sudah absen pulang!');
        window.location='../pages/dashboard_karyawan.php';
    </script>
    ";

    exit;

}

$update = mysqli_query($conn,

"UPDATE absensi
SET jam_pulang='$jam'
WHERE id='".$data['id']."'"

);

if($update){

    header("Location:../pages/dashboard_karyawan.php");
    exit;

}else{

    die(mysqli_error($conn));

}

?>