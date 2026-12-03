<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

// =====================================
// VALIDASI SUPERADMIN
// =====================================

if($_SESSION['role'] != 'superadmin'){

    echo "
    <script>
        alert('Hanya Super Admin yang bisa akses!');
        window.location='../index.php';
    </script>
    ";

    exit;

}

// =====================================
// VALIDASI METHOD
// =====================================

if($_SERVER['REQUEST_METHOD'] != 'POST'){

    header("Location:../pages/user.php");
    exit;

}

// =====================================
// AMBIL DATA
// =====================================

$id = isset($_POST['id']) ? $_POST['id'] : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$role = isset($_POST['role']) ? $_POST['role'] : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// =====================================
// VALIDASI INPUT
// =====================================

if($id == '' || $email == '' || $role == ''){

    echo "
    <script>
        alert('Data tidak lengkap!');
        window.location='../pages/user.php';
    </script>
    ";

    exit;

}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){

    echo "
    <script>
        alert('Format email tidak valid!');
        window.location='../pages/user.php';
    </script>
    ";

    exit;

}

// =====================================
// VALIDASI ROLE
// =====================================

if(
    $role != 'superadmin'
    &&
    $role != 'hrd'
    &&
    $role != 'manager'
    &&
    $role != 'karyawan'
){

    echo "
    <script>
        alert('Role tidak valid!');
        window.location='../pages/user.php';
    </script>
    ";

    exit;

}

// =====================================
// CEK USER + DATA LAMA
// =====================================

$cekUser = mysqli_query($conn,

"SELECT
users.*,
karyawan.nama

FROM users

LEFT JOIN karyawan
ON users.karyawan_id = karyawan.id

WHERE users.id='$id'"

);

if(!$cekUser){

    die(mysqli_error($conn));

}

if(mysqli_num_rows($cekUser) == 0){

    echo "
    <script>
        alert('User tidak ditemukan!');
        window.location='../pages/user.php';
    </script>
    ";

    exit;

}

$dataUser = mysqli_fetch_array($cekUser);

$usernameTarget = $dataUser['username'];

$roleLama = $dataUser['role'];

$emailLama = ($dataUser['email'] != NULL && $dataUser['email'] != '')
? $dataUser['email']
: '-';

$namaKaryawan = ($dataUser['nama'] != NULL) ? $dataUser['nama'] : '-';

// =====================================
// CEK EMAIL DUPLIKAT
// =====================================

$cekEmail = mysqli_query($conn,

"SELECT * FROM users
WHERE email='$email'
AND id != '$id'"

);

if(!$cekEmail){

    die(mysqli_error($conn));

}

if(mysqli_num_rows($cekEmail) > 0){

    echo "
    <script>
        alert('Email sudah digunakan oleh user lain!');
        window.location='../pages/user.php';
    </script>
    ";

    exit;

}

// =====================================
// UPDATE ROLE + EMAIL
// =====================================

$updateUser = mysqli_query($conn,

"UPDATE users
SET role='$role',
email='$email'
WHERE id='$id'"

);

if(!$updateUser){

    die(mysqli_error($conn));

}

// =====================================
// UPDATE PASSWORD
// =====================================

$passwordDiubah = false;

if($password != ''){

    $passwordBaru = MD5($password);

    $updatePassword = mysqli_query($conn,

    "UPDATE users
    SET password='$passwordBaru'
    WHERE id='$id'"

    );

    if(!$updatePassword){

        die(mysqli_error($conn));

    }

    $passwordDiubah = true;

}

// =====================================
// UPDATE SESSION JIKA USER SENDIRI
// =====================================

if($_SESSION['user_id'] == $id){

    $_SESSION['role'] = $role;

}

// =====================================
// LOG AKTIVITAS
// =====================================

$user_id = $_SESSION['user_id'];

$admin = $_SESSION['username'];

$aktivitas =
$admin .
" mengupdate akun user " .
$usernameTarget .
" milik " .
$namaKaryawan .
". Email dari " .
$emailLama .
" menjadi " .
$email .
". Role dari " .
strtoupper($roleLama) .
" menjadi " .
strtoupper($role);

if($passwordDiubah){

    $aktivitas .= ". Password user juga direset";

}

mysqli_query($conn,

"INSERT INTO log_aktivitas(
    user_id,
    aktivitas
) VALUES (
    '$user_id',
    '$aktivitas'
)"

);

// =====================================
// SUCCESS
// =====================================

echo "
<script>
    alert('User berhasil diupdate!');
    window.location='../pages/user.php';
</script>
";

?>