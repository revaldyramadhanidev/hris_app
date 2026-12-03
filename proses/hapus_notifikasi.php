<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $role = $_SESSION['role'];
    $karyawan_id = isset($_SESSION['karyawan_id']) ? $_SESSION['karyawan_id'] : '';

    if($role == 'karyawan'){

        mysqli_query($conn,

        "DELETE FROM notifikasi
        WHERE id='$id'
        AND karyawan_id='$karyawan_id'"

        );

    }else{

        mysqli_query($conn,

        "DELETE FROM notifikasi
        WHERE id='$id'
        AND role_tujuan='$role'"

        );

    }

    header("Location:../pages/notifikasi.php");
    exit;

}else{

    header("Location:../pages/notifikasi.php");
    exit;

}

?>