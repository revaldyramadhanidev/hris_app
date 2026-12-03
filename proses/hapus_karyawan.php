<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

// CEK ID

if(isset($_GET['id'])){

    $id = $_GET['id'];

    // =====================================
    // AMBIL DATA KARYAWAN DULU UNTUK LOG
    // =====================================

    $dataKaryawan = mysqli_query($conn,

    "SELECT
    karyawan.*,
    jabatan.nama_jabatan

    FROM karyawan

    LEFT JOIN jabatan
    ON karyawan.jabatan_id = jabatan.id

    WHERE karyawan.id='$id'"

    );

    $karyawan = mysqli_fetch_array($dataKaryawan);

    if(!$karyawan){

        echo "
        <script>
            alert('Data karyawan tidak ditemukan!');
            window.location='../pages/karyawan.php';
        </script>
        ";

        exit;

    }

    $namaKaryawan = $karyawan['nama'];
    $nikKaryawan = $karyawan['nik'];
    $jabatanKaryawan = $karyawan['nama_jabatan'];
    $fotoKaryawan = $karyawan['foto'];

    // =====================================
    // HAPUS FOTO JIKA ADA
    // =====================================

    if($fotoKaryawan != ''){

        $pathFoto = '../assets/uploads/' . $fotoKaryawan;

        if(file_exists($pathFoto)){

            unlink($pathFoto);

        }

    }

    // =====================================
    // HAPUS DATA TERKAIT DULU
    // =====================================

    mysqli_query($conn,

    "DELETE FROM absensi
    WHERE karyawan_id='$id'"

    );

    mysqli_query($conn,

    "DELETE FROM cuti
    WHERE karyawan_id='$id'"

    );

    mysqli_query($conn,

    "DELETE FROM penggajian
    WHERE karyawan_id='$id'"

    );

    mysqli_query($conn,

    "DELETE FROM notifikasi
    WHERE karyawan_id='$id'"

    );

    mysqli_query($conn,

    "DELETE FROM users
    WHERE karyawan_id='$id'"

    );

    // =====================================
    // BARU HAPUS KARYAWAN
    // =====================================

    $hapus = mysqli_query($conn,

    "DELETE FROM karyawan
    WHERE id='$id'"

    );

    // =====================================
    // JIKA BERHASIL
    // =====================================

    if($hapus){

        // ==========================
        // LOG AKTIVITAS
        // ==========================

        $user_id = $_SESSION['user_id'];
        $username = $_SESSION['username'];

        $aktivitas =
        $username .
        " menghapus data karyawan " .
        $namaKaryawan .
        " dengan NIK " .
        $nikKaryawan .
        " dan jabatan " .
        $jabatanKaryawan;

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
            alert('Data karyawan berhasil dihapus!');
            window.location='../pages/karyawan.php';
        </script>
        ";

        exit;

    }else{

        die(mysqli_error($conn));

    }

}else{

    header("Location:../pages/karyawan.php");
    exit;

}

?>