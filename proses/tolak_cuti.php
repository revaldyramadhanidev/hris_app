<?php

include '../config/koneksi.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $update = mysqli_query($conn,

    "UPDATE cuti
    SET status='Ditolak'
    WHERE id='$id'
    AND status='Pending'"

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