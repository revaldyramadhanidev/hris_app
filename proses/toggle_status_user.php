<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

if($_SESSION['role'] != 'admin'){
    header("Location:../index.php");
    exit;
}

$id = $_GET['id'];
$status = $_GET['status'];

if($status != 'aktif' && $status != 'nonaktif'){
    header("Location:../pages/user.php");
    exit;
}

mysqli_query($conn,

"UPDATE users
SET status='$status'
WHERE id='$id'"

);

header("Location:../pages/user.php");
exit;

?>