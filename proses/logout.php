<?php

include '../config/koneksi.php';

session_start();

// ==========================
// LOG AKTIVITAS LOGOUT
// ==========================

if(isset($_SESSION['user_id'])){

    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $role = $_SESSION['role'];

    $aktivitas =
    $username .
    " logout dari sistem sebagai " .
    strtoupper($role);

    mysqli_query($conn,

    "INSERT INTO log_aktivitas(
        user_id,
        aktivitas
    ) VALUES (
        '$user_id',
        '$aktivitas'
    )"

    );

}

// ==========================
// DESTROY SESSION
// ==========================

session_destroy();

header("Location:../login.php");

?>