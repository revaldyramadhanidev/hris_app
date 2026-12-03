<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password_plain = trim($_POST['password']);
    $password = MD5($password_plain);
    $role = $_POST['role'];

    $karyawan_id = isset($_POST['karyawan_id'])
    ? $_POST['karyawan_id']
    : '';

    // CEK DATA KARYAWAN

    $jumlahKaryawan = mysqli_num_rows(
        mysqli_query($conn, "SELECT * FROM karyawan")
    );

    if($jumlahKaryawan == 0){

        echo "
        <script>
            alert('Data karyawan belum ada! Tambahkan data karyawan terlebih dahulu.');
            window.location='../pages/user.php';
        </script>
        ";

        exit;

    }

    // VALIDASI INPUT

    if(
        $username == ''
        ||
        $email == ''
        ||
        $password_plain == ''
        ||
        $role == ''
        ||
        $karyawan_id == ''
    ){

        echo "
        <script>
            alert('Semua data wajib diisi, termasuk email dan NIK karyawan!');
            window.location='../pages/user.php';
        </script>
        ";

        exit;

    }

    // VALIDASI EMAIL

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){

        echo "
        <script>
            alert('Format email tidak valid!');
            window.location='../pages/user.php';
        </script>
        ";

        exit;

    }

    // VALIDASI ROLE BARU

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

    // CEK USERNAME

    $cekUsername = mysqli_query($conn,

    "SELECT * FROM users
    WHERE username='$username'"

    );

    if(mysqli_num_rows($cekUsername) > 0){

        echo "
        <script>
            alert('Username sudah digunakan!');
            window.location='../pages/user.php';
        </script>
        ";

        exit;

    }

    // CEK EMAIL

    $cekEmail = mysqli_query($conn,

    "SELECT * FROM users
    WHERE email='$email'"

    );

    if(mysqli_num_rows($cekEmail) > 0){

        echo "
        <script>
            alert('Email sudah digunakan!');
            window.location='../pages/user.php';
        </script>
        ";

        exit;

    }

    // CEK DATA KARYAWAN ADA ATAU TIDAK

    $cekDataKaryawan = mysqli_query($conn,

    "SELECT
    karyawan.*,
    jabatan.nama_jabatan

    FROM karyawan

    LEFT JOIN jabatan
    ON karyawan.jabatan_id = jabatan.id

    WHERE karyawan.id='$karyawan_id'"

    );

    if(mysqli_num_rows($cekDataKaryawan) == 0){

        echo "
        <script>
            alert('Data karyawan tidak ditemukan!');
            window.location='../pages/user.php';
        </script>
        ";

        exit;

    }

    $dataKaryawan = mysqli_fetch_array($cekDataKaryawan);

    // CEK KARYAWAN SUDAH PUNYA AKUN ATAU BELUM

    $cekKaryawan = mysqli_query($conn,

    "SELECT * FROM users
    WHERE karyawan_id='$karyawan_id'"

    );

    if(mysqli_num_rows($cekKaryawan) > 0){

        echo "
        <script>
            alert('Karyawan ini sudah punya akun!');
            window.location='../pages/user.php';
        </script>
        ";

        exit;

    }

    // INSERT USER

    $insert = mysqli_query($conn,

    "INSERT INTO users(
        username,
        email,
        password,
        role,
        karyawan_id,
        status
    )

    VALUES(
        '$username',
        '$email',
        '$password',
        '$role',
        '$karyawan_id',
        'aktif'
    )"

    );

    if($insert){

        // LOG AKTIVITAS

        $user_id = $_SESSION['user_id'];

        $admin = $_SESSION['username'];

        $aktivitas =
        $admin .
        " menambahkan akun user baru dengan username " .
        $username .
        " dan email " .
        $email .
        " untuk karyawan " .
        $dataKaryawan['nama'] .
        " sebagai " .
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

        echo "
        <script>
            alert('User berhasil ditambahkan!');
            window.location='../pages/user.php';
        </script>
        ";

        exit;

    }else{

        die(mysqli_error($conn));

    }

}else{

    header("Location:../pages/user.php");
    exit;

}

?>