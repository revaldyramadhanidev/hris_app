<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $user_id = $_SESSION['user_id'];

    $password = trim($_POST['password']);

    $konfirmasi_password = trim($_POST['konfirmasi_password']);

    // VALIDASI KOSONG

    if($password == '' || $konfirmasi_password == ''){

        echo "
        <script>
            alert('Password baru dan konfirmasi password wajib diisi!');
            window.location='../pages/profil.php';
        </script>
        ";

        exit;

    }

    // VALIDASI PANJANG PASSWORD

    if(strlen($password) < 5){

        echo "
        <script>
            alert('Password minimal 5 karakter!');
            window.location='../pages/profil.php';
        </script>
        ";

        exit;

    }

    // VALIDASI KONFIRMASI

    if($password != $konfirmasi_password){

        echo "
        <script>
            alert('Konfirmasi password tidak cocok!');
            window.location='../pages/profil.php';
        </script>
        ";

        exit;

    }

    // HASH PASSWORD
    // MASIH PAKAI MD5 AGAR COCOK DENGAN LOGIN_PROSES KAMU SAAT INI

    $passwordBaru = MD5($password);

    // UPDATE PASSWORD

    $update = mysqli_query($conn,

    "UPDATE users
    SET password='$passwordBaru'
    WHERE id='$user_id'"

    );

    if($update){

        echo "
        <script>
            alert('Password berhasil diupdate! Silakan login kembali.');
            window.location='../proses/logout.php';
        </script>
        ";

        exit;

    }else{

        die(mysqli_error($conn));

    }

}else{

    header("Location:../pages/profil.php");
    exit;

}

?>