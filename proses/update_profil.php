<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $user_id = $_SESSION['user_id'];

    $karyawan_id = isset($_POST['karyawan_id']) ? $_POST['karyawan_id'] : '';

    $fotoLama = isset($_POST['foto_lama']) ? $_POST['foto_lama'] : '';

    $fotoBaru = $fotoLama;

    // VALIDASI KARYAWAN ID

    if($karyawan_id == ''){

        echo "
        <script>
            alert('Akun belum terhubung ke data karyawan!');
            window.location='../pages/profil.php';
        </script>
        ";

        exit;

    }

    // VALIDASI DATA KARYAWAN HARUS MILIK USER LOGIN

    $cekKaryawan = mysqli_query($conn,

    "SELECT * FROM users
    WHERE id='$user_id'
    AND karyawan_id='$karyawan_id'"

    );

    if(mysqli_num_rows($cekKaryawan) == 0){

        echo "
        <script>
            alert('Akses tidak valid!');
            window.location='../pages/profil.php';
        </script>
        ";

        exit;

    }

    // UPLOAD FOTO BARU JIKA ADA

    if(isset($_FILES['foto']) && $_FILES['foto']['name'] != ''){

        $namaFoto = $_FILES['foto']['name'];

        $tmpFoto = $_FILES['foto']['tmp_name'];

        $ukuranFoto = $_FILES['foto']['size'];

        $errorFoto = $_FILES['foto']['error'];

        $ext = strtolower(pathinfo($namaFoto, PATHINFO_EXTENSION));

        $allowed = array(
            'jpg',
            'jpeg',
            'png',
            'webp'
        );

        // CEK ERROR UPLOAD

        if($errorFoto != 0){

            echo "
            <script>
                alert('Terjadi kesalahan saat upload foto!');
                window.location='../pages/edit_profil.php';
            </script>
            ";

            exit;

        }

        // VALIDASI FORMAT

        if(!in_array($ext, $allowed)){

            echo "
            <script>
                alert('Format foto harus JPG, JPEG, PNG, atau WEBP!');
                window.location='../pages/edit_profil.php';
            </script>
            ";

            exit;

        }

        // VALIDASI UKURAN

        if($ukuranFoto > 2000000){

            echo "
            <script>
                alert('Ukuran foto maksimal 2MB!');
                window.location='../pages/edit_profil.php';
            </script>
            ";

            exit;

        }

        // FOLDER UPLOAD

        $folderUpload = '../assets/uploads/';

        if(!is_dir($folderUpload)){

            mkdir($folderUpload, 0777, true);

        }

        // GENERATE NAMA FILE BARU

        $fotoBaru =
        'profil_' .
        $user_id .
        '_' .
        time() .
        '_' .
        rand(1000,9999) .
        '.' .
        $ext;

        // UPLOAD FILE

        $upload = move_uploaded_file(
            $tmpFoto,
            $folderUpload . $fotoBaru
        );

        if(!$upload){

            echo "
            <script>
                alert('Foto gagal diupload!');
                window.location='../pages/edit_profil.php';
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

    // UPDATE FOTO PROFIL

    $update = mysqli_query($conn,

    "UPDATE karyawan
    SET foto='$fotoBaru'
    WHERE id='$karyawan_id'"

    );

    if($update){

        echo "
        <script>
            alert('Profil berhasil diupdate!');
            window.location='../pages/profil.php';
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