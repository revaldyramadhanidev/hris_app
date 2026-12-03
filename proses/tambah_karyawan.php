<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

// CEK METHOD

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    // =====================================
    // AMBIL DATA
    // =====================================

    $nik = $_POST['nik'];

    $nama = $_POST['nama'];

    $jabatan = $_POST['jabatan'];

    $foto = NULL;

    // =====================================
    // VALIDASI INPUT
    // =====================================

    if($nik == '' || $nama == '' || $jabatan == ''){

        echo "
        <script>
            alert('Semua data wajib diisi!');
            window.location='../pages/karyawan.php';
        </script>
        ";

        exit;

    }

    // =====================================
    // VALIDASI NIK
    // =====================================

    $cek = mysqli_num_rows(

    mysqli_query($conn,

    "SELECT * FROM karyawan
    WHERE nik='$nik'"

    )

    );

    // =====================================
    // JIKA NIK SUDAH ADA
    // =====================================

    if($cek > 0){

        echo "
        <script>
            alert('NIK sudah digunakan!');
            window.location='../pages/karyawan.php';
        </script>
        ";

        exit;

    }

    // =====================================
    // AMBIL GAJI DARI JABATAN
    // =====================================

    $dataJabatan = mysqli_query($conn,

    "SELECT * FROM jabatan
    WHERE id='$jabatan'"

    );

    if(mysqli_num_rows($dataJabatan) == 0){

        echo "
        <script>
            alert('Data jabatan tidak ditemukan!');
            window.location='../pages/karyawan.php';
        </script>
        ";

        exit;

    }

    $jabatanData = mysqli_fetch_array($dataJabatan);

    $gaji = $jabatanData['gaji_pokok'];

    $namaJabatan = $jabatanData['nama_jabatan'];

    // =====================================
    // UPLOAD FOTO
    // =====================================

    if(isset($_FILES['foto']) && $_FILES['foto']['name'] != ''){

        $namaFoto = $_FILES['foto']['name'];

        $tmpFoto = $_FILES['foto']['tmp_name'];

        $ukuranFoto = $_FILES['foto']['size'];

        $ext = strtolower(

            pathinfo(
                $namaFoto,
                PATHINFO_EXTENSION
            )

        );

        $allowed = array(

            'jpg',
            'jpeg',
            'png',
            'webp'

        );

        // VALIDASI EXTENSION

        if(!in_array($ext, $allowed)){

            echo "
            <script>
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP!');
                window.location='../pages/karyawan.php';
            </script>
            ";

            exit;

        }

        // VALIDASI SIZE

        if($ukuranFoto > 2000000){

            echo "
            <script>
                alert('Ukuran foto maksimal 2MB!');
                window.location='../pages/karyawan.php';
            </script>
            ";

            exit;

        }

        // FOLDER UPLOAD

        $folderUpload = '../assets/uploads/';

        if(!is_dir($folderUpload)){

            mkdir($folderUpload, 0777, true);

        }

        // GENERATE NAMA FOTO

        $foto =
        'karyawan_' .
        time() .
        '_' .
        rand(1000,9999) .
        '.' .
        $ext;

        // UPLOAD FILE

        move_uploaded_file(
            $tmpFoto,
            $folderUpload . $foto
        );

    }

    // =====================================
    // INSERT DATA
    // =====================================

    $insert = mysqli_query($conn,

    "INSERT INTO karyawan(

        nik,
        nama,
        jabatan_id,
        gaji_pokok,
        foto

    )

    VALUES(

        '$nik',
        '$nama',
        '$jabatan',
        '$gaji',
        '$foto'

    )"

    );

    // =====================================
    // BERHASIL
    // =====================================

    if($insert){

        // ==========================
        // LOG AKTIVITAS
        // ==========================

        $user_id = $_SESSION['user_id'];

        $username = $_SESSION['username'];

        $aktivitas =
        $username .
        " menambahkan data karyawan baru: " .
        $nama .
        " dengan jabatan " .
        $namaJabatan;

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
            alert('Data karyawan berhasil ditambahkan!');
            window.location='../pages/karyawan.php';
        </script>
        ";

        exit;

    }else{

        echo mysqli_error($conn);

    }

}else{

    header("Location:../pages/karyawan.php");

    exit;

}

?>