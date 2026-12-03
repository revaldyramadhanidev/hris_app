<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $karyawan = $_POST['karyawan'];
    $jenis_cuti = $_POST['jenis_cuti'];
    $tanggal_mulai = $_POST['tanggal_mulai'];
    $tanggal_selesai = $_POST['tanggal_selesai'];
    $alasan = $_POST['alasan'];
    $status = "Pending";

    if($karyawan == '' || $jenis_cuti == '' || $tanggal_mulai == '' || $tanggal_selesai == '' || $alasan == ''){

        echo "
        <script>
            alert('Semua data wajib diisi!');
            window.location='../pages/cuti.php';
        </script>
        ";

        exit;

    }

    if($tanggal_selesai < $tanggal_mulai){

        echo "
        <script>
            alert('Tanggal selesai tidak boleh lebih kecil dari tanggal mulai!');
            window.location='../pages/cuti.php';
        </script>
        ";

        exit;

    }

    $mulai = new DateTime($tanggal_mulai);
    $selesai = new DateTime($tanggal_selesai);
    $total_hari = $mulai->diff($selesai)->days + 1;

    $cekKaryawan = mysqli_query($conn,

    "SELECT * FROM karyawan
    WHERE id='$karyawan'"

    );

    if(mysqli_num_rows($cekKaryawan) == 0){

        echo "
        <script>
            alert('Karyawan tidak ditemukan!');
            window.location='../pages/cuti.php';
        </script>
        ";

        exit;

    }

    $dataKaryawan = mysqli_fetch_array($cekKaryawan);

    if($jenis_cuti == 'Cuti Tahunan'){

        if($total_hari > $dataKaryawan['jatah_cuti']){

            echo "
            <script>
                alert('Jatah cuti tahunan tidak mencukupi!');
                window.location='../pages/cuti.php';
            </script>
            ";

            exit;

        }

    }

    if($jenis_cuti == 'Cuti Hamil'){

        if($total_hari > 90){

            echo "
            <script>
                alert('Cuti hamil maksimal 90 hari!');
                window.location='../pages/cuti.php';
            </script>
            ";

            exit;

        }

    }

    if(
        $jenis_cuti != 'Cuti Tahunan'
        &&
        $jenis_cuti != 'Cuti Hamil'
        &&
        $jenis_cuti != 'Izin'
    ){

        echo "
        <script>
            alert('Jenis cuti tidak valid!');
            window.location='../pages/cuti.php';
        </script>
        ";

        exit;

    }

    $insert = mysqli_query($conn,

    "INSERT INTO cuti(

        karyawan_id,
        jenis_cuti,
        tanggal_mulai,
        tanggal_selesai,
        total_hari,
        alasan,
        status

    ) VALUES (

        '$karyawan',
        '$jenis_cuti',
        '$tanggal_mulai',
        '$tanggal_selesai',
        '$total_hari',
        '$alasan',
        '$status'

    )"

    );

    if($insert){

        // ==========================
        // NOTIFIKASI KE APPROVER
        // ==========================

        $namaKaryawan = $dataKaryawan['nama'];

        $pesan =
        "Pengajuan " .
        $jenis_cuti .
        " baru dari " .
        $namaKaryawan .
        " selama " .
        $total_hari .
        " hari.";

        mysqli_query($conn,

        "INSERT INTO notifikasi(
            karyawan_id,
            role_tujuan,
            pesan,
            status
        ) VALUES (
            NULL,
            'superadmin',
            '$pesan',
            'belum_dibaca'
        )"

        );

        mysqli_query($conn,

        "INSERT INTO notifikasi(
            karyawan_id,
            role_tujuan,
            pesan,
            status
        ) VALUES (
            NULL,
            'hrd',
            '$pesan',
            'belum_dibaca'
        )"

        );

        mysqli_query($conn,

        "INSERT INTO notifikasi(
            karyawan_id,
            role_tujuan,
            pesan,
            status
        ) VALUES (
            NULL,
            'manager',
            '$pesan',
            'belum_dibaca'
        )"

        );

        echo "
        <script>
            alert('Pengajuan cuti berhasil dikirim!');
            window.location='../pages/cuti.php';
        </script>
        ";

        exit;

    }else{

        die(mysqli_error($conn));

    }

}else{

    header("Location:../pages/cuti.php");
    exit;

}

?>