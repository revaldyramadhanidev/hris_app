<?php

include '../config/koneksi.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $cuti = mysqli_query($conn,

    "SELECT * FROM cuti
    WHERE id='$id'"

    );

    if(mysqli_num_rows($cuti) == 0){

        header("Location:../pages/approval_cuti.php");
        exit;

    }

    $data = mysqli_fetch_array($cuti);

    $karyawan_id = $data['karyawan_id'];
    $jenis_cuti = $data['jenis_cuti'];
    $total_hari = $data['total_hari'];
    $status_lama = $data['status'];

    if($status_lama != 'Disetujui'){

        header("Location:../pages/approval_cuti.php");
        exit;

    }

    if($jenis_cuti == 'Cuti Tahunan'){

        mysqli_query($conn,

        "UPDATE karyawan
        SET jatah_cuti = jatah_cuti + $total_hari
        WHERE id='$karyawan_id'"

        );

    }

    $update = mysqli_query($conn,

    "UPDATE cuti
    SET status='Dibatalkan'
    WHERE id='$id'
    AND status='Disetujui'"

    );

    if($update){

        header("Location:../pages/approval_cuti.php");
        exit;

    }else{

        die(mysqli_error($conn));

    }

}else{

    header("Location:../pages/approval_cuti.php");
    exit;

}

?>