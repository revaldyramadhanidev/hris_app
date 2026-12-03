<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $id = $_POST['id'];

    $nik = $_POST['nik'];

    $nama = $_POST['nama'];

    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    $jabatan = $_POST['jabatan'];

    $fotoLama = isset($_POST['foto_lama']) ? $_POST['foto_lama'] : '';

    $fotoBaru = $fotoLama;

    // VALIDASI EMAIL JIKA DIISI

    if($email != ''){

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){

            echo "
            <script>
                alert('Format email tidak valid!');
                window.location='../pages/edit_karyawan.php?id=$id';
            </script>
            ";

            exit;

        }

        $cekEmail = mysqli_query($conn,

        "SELECT * FROM users
        WHERE email='$email'
        AND karyawan_id != '$id'"

        );

        if(mysqli_num_rows($cekEmail) > 0){

            echo "
            <script>
                alert('Email sudah digunakan oleh user lain!');
                window.location='../pages/edit_karyawan.php?id=$id';
            </script>
            ";

            exit;

        }

    }

    // VALIDASI NIK DUPLIKAT

    $cek = mysqli_num_rows(

    mysqli_query($conn,

    "SELECT * FROM karyawan
    WHERE nik='$nik'
    AND id != '$id'"

    )

    );

    if($cek > 0){

        echo "
        <script>
            alert('NIK sudah digunakan!');
            window.location='../pages/karyawan.php';
        </script>
        ";

        exit;

    }

    // AMBIL DATA LAMA

    $dataLama = mysqli_query($conn,

    "SELECT
    karyawan.*,
    jabatan.nama_jabatan,
    users.email AS email_lama

    FROM karyawan

    LEFT JOIN jabatan
    ON karyawan.jabatan_id = jabatan.id

    LEFT JOIN users
    ON users.karyawan_id = karyawan.id

    WHERE karyawan.id='$id'"

    );

    $lama = mysqli_fetch_array($dataLama);

    // AMBIL DATA JABATAN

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

    $namaJabatan = strtolower($jabatanData['nama_jabatan']);

    $namaJabatanBaru = $jabatanData['nama_jabatan'];

    $gaji = $jabatanData['gaji_pokok'];

    // UPLOAD FOTO BARU JIKA ADA

    if(isset($_FILES['foto']) && $_FILES['foto']['name'] != ''){

        $namaFoto = $_FILES['foto']['name'];

        $tmpFoto = $_FILES['foto']['tmp_name'];

        $ukuranFoto = $_FILES['foto']['size'];

        $ext = strtolower(pathinfo($namaFoto, PATHINFO_EXTENSION));

        $allowed = array('jpg','jpeg','png','webp');

        if(!in_array($ext, $allowed)){

            echo "
            <script>
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP!');
                window.location='../pages/edit_karyawan.php?id=$id';
            </script>
            ";

            exit;

        }

        if($ukuranFoto > 2000000){

            echo "
            <script>
                alert('Ukuran foto maksimal 2MB!');
                window.location='../pages/edit_karyawan.php?id=$id';
            </script>
            ";

            exit;

        }

        $folderUpload = '../assets/uploads/';

        if(!is_dir($folderUpload)){

            mkdir($folderUpload, 0777, true);

        }

        $fotoBaru =
        'karyawan_' .
        time() .
        '_' .
        rand(1000,9999) .
        '.' .
        $ext;

        $upload = move_uploaded_file(
            $tmpFoto,
            $folderUpload . $fotoBaru
        );

        if(!$upload){

            echo "
            <script>
                alert('Foto gagal diupload!');
                window.location='../pages/edit_karyawan.php?id=$id';
            </script>
            ";

            exit;

        }

        // HAPUS FOTO LAMA JIKA ADA

        if($fotoLama != ''){

            $pathFotoLama = $folderUpload . $fotoLama;

            if(file_exists($pathFotoLama)){

                unlink($pathFotoLama);

            }

        }

    }

    // UPDATE DATA KARYAWAN

    $update = mysqli_query($conn,

    "UPDATE karyawan SET
    nik='$nik',
    nama='$nama',
    jabatan_id='$jabatan',
    gaji_pokok='$gaji',
    foto='$fotoBaru'
    WHERE id='$id'"

    );

    if(!$update){

        die(mysqli_error($conn));

    }

    // TENTUKAN ROLE OTOMATIS

    $roleBaru = 'karyawan';

    if(
        strpos($namaJabatan, 'direktur') !== false
        ||
        strpos($namaJabatan, 'general manager') !== false
        ||
        strpos($namaJabatan, 'manager it') !== false
    ){

        $roleBaru = 'superadmin';

    }elseif(
        strpos($namaJabatan, 'manager hr') !== false
        ||
        strpos($namaJabatan, 'staff hr') !== false
    ){

        $roleBaru = 'hrd';

    }elseif(
        strpos($namaJabatan, 'supervisor') !== false
    ){

        $roleBaru = 'manager';

    }else{

        $roleBaru = 'karyawan';

    }

    // UPDATE ROLE + EMAIL USER JIKA SUDAH PUNYA AKUN

    mysqli_query($conn,

    "UPDATE users
    SET role='$roleBaru',
    email='$email'
    WHERE karyawan_id='$id'"

    );

    // ==========================
    // LOG AKTIVITAS
    // ==========================

    $user_id = $_SESSION['user_id'];

    $username = $_SESSION['username'];

    $namaLama = isset($lama['nama']) ? $lama['nama'] : '-';

    $jabatanLama = isset($lama['nama_jabatan']) ? $lama['nama_jabatan'] : '-';

    $emailLama = isset($lama['email_lama']) && $lama['email_lama'] != ''
    ? $lama['email_lama']
    : '-';

    $emailBaru = $email != '' ? $email : '-';

    $aktivitas =
    $username .
    " mengupdate data karyawan " .
    $namaLama .
    " menjadi " .
    $nama .
    ". Jabatan: " .
    $jabatanLama .
    " menjadi " .
    $namaJabatanBaru .
    ". Email akun: " .
    $emailLama .
    " menjadi " .
    $emailBaru .
    ". Role otomatis menjadi " .
    strtoupper($roleBaru);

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
        alert('Data karyawan berhasil diupdate, email akun tersimpan, foto tersimpan, dan role otomatis disesuaikan!');
        window.location='../pages/karyawan.php';
    </script>
    ";

    exit;

}else{

    header("Location:../pages/karyawan.php");
    exit;

}

?>