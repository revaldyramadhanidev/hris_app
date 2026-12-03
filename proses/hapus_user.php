<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

// =====================================
// HANYA SUPERADMIN
// =====================================

if($_SESSION['role'] != 'superadmin'){

    echo "
    <script>
        alert('Hanya Super Admin yang bisa menghapus user!');
        window.location='../index.php';
    </script>
    ";

    exit;

}

// =====================================
// CEK ID
// =====================================

if(!isset($_GET['id'])){

    header("Location:../pages/user.php");
    exit;

}

$id = $_GET['id'];

// =====================================
// CEK USER
// =====================================

$data = mysqli_query($conn,

"SELECT
users.*,
karyawan.nama

FROM users

LEFT JOIN karyawan
ON users.karyawan_id = karyawan.id

WHERE users.id='$id'"

);

if(mysqli_num_rows($data) == 0){

    echo "
    <script>
        alert('User tidak ditemukan!');
        window.location='../pages/user.php';
    </script>
    ";

    exit;

}

$user = mysqli_fetch_array($data);

// =====================================
// CEGAH HAPUS AKUN SENDIRI
// =====================================

if($_SESSION['user_id'] == $id){

    echo "
    <script>
        alert('Anda tidak bisa menghapus akun sendiri!');
        window.location='../pages/user.php';
    </script>
    ";

    exit;

}

// =====================================
// HAPUS USER
// =====================================

$hapus = mysqli_query($conn,

"DELETE FROM users
WHERE id='$id'"

);

if($hapus){

    // ==========================
    // LOG AKTIVITAS
    // ==========================

    $admin = $_SESSION['username'];

    $aktivitas =
    $admin .
    " menghapus akun user " .
    $user['username'];

    if($user['nama'] != NULL){

        $aktivitas .=
        " milik " .
        $user['nama'];

    }

    mysqli_query($conn,

    "INSERT INTO log_aktivitas(
        user_id,
        aktivitas
    ) VALUES (
        '".$_SESSION['user_id']."',
        '$aktivitas'
    )"

    );

    echo "
    <script>
        alert('User berhasil dihapus!');
        window.location='../pages/user.php';
    </script>
    ";

}else{

    die(mysqli_error($conn));

}

?>