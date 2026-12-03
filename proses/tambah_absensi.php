<?php

include '../config/koneksi.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $nik = trim($_POST['nik']);
    $tanggal = $_POST['tanggal'];
    $status = $_POST['status'];

    date_default_timezone_set('Asia/Jakarta');

    $jam_sekarang = date('H:i:s');

    // =========================
    // CEK KARYAWAN
    // =========================

    $karyawan = mysqli_query($conn,

    "SELECT * FROM karyawan
    WHERE nik='$nik'"

    );

    if(mysqli_num_rows($karyawan) == 0){

        echo "

        <script>

            alert('NIK karyawan tidak ditemukan!');

            window.location='../pages/absensi.php';

        </script>

        ";

        exit;

    }

    $data = mysqli_fetch_array($karyawan);

    $karyawan_id = $data['id'];

    // =========================
    // CEK ABSENSI HARI INI
    // =========================

    $cek = mysqli_query($conn,

    "SELECT * FROM absensi

    WHERE karyawan_id='$karyawan_id'

    AND tanggal='$tanggal'"

    );

    // =========================================
    // JIKA SUDAH ABSEN = ABSEN PULANG
    // =========================================

    if(mysqli_num_rows($cek) > 0){

        $absen = mysqli_fetch_array($cek);

        // SUDAH ADA JAM PULANG

        if($absen['jam_pulang'] != NULL){

            echo "

            <script>

                alert('Karyawan sudah absen pulang!');

                window.location='../pages/absensi.php';

            </script>

            ";

            exit;

        }

        // UPDATE JAM PULANG

        $jam_masuk = strtotime($absen['jam_masuk']);

        $jam_pulang = strtotime($jam_sekarang);

        // HITUNG TOTAL JAM KERJA

        $selisih = $jam_pulang - $jam_masuk;

        $jam = floor($selisih / 3600);

        $menit = floor(($selisih % 3600) / 60);

        $total_jam = $jam . " Jam " . $menit . " Menit";

        $update = mysqli_query($conn,

        "UPDATE absensi SET

        jam_pulang='$jam_sekarang',
        total_jam='$total_jam'

        WHERE id='".$absen['id']."'"

        );

        if($update){

            echo "

            <script>

                alert('Absensi pulang berhasil!');

                window.location='../pages/absensi.php';

            </script>

            ";

        }else{

            die(mysqli_error($conn));

        }

        exit;

    }

    // =========================================
    // ABSEN MASUK
    // =========================================

    $jam = strtotime($jam_sekarang);

    // SHIFT 1

    if(
        $jam >= strtotime("07:00:00")
        &&
        $jam < strtotime("15:00:00")
    ){

        $shift = "Shift 1";

        $batas_masuk = strtotime("07:10:00");

    }

    // SHIFT 2

    elseif(
        $jam >= strtotime("15:00:00")
        &&
        $jam < strtotime("23:00:00")
    ){

        $shift = "Shift 2";

        $batas_masuk = strtotime("15:10:00");

    }

    // SHIFT 3

    else{

        $shift = "Shift 3";

        $batas_masuk = strtotime("23:10:00");

    }

    // AUTO TERLAMBAT

    if($status == "Hadir"){

        if($jam > $batas_masuk){

            $status = "Terlambat";

        }

    }

    // SIMPAN ABSEN MASUK

    $insert = mysqli_query($conn,

    "INSERT INTO absensi(

    karyawan_id,
    tanggal,
    jam_masuk,
    shift,
    status

    )

    VALUES(

    '$karyawan_id',
    '$tanggal',
    '$jam_sekarang',
    '$shift',
    '$status'

    )"

    );

    if($insert){

        echo "

        <script>

            alert('Absensi masuk berhasil!');

            window.location='../pages/absensi.php';

        </script>

        ";

    }else{

        die(mysqli_error($conn));

    }

}else{

    header('Location:../pages/absensi.php');

}

?>