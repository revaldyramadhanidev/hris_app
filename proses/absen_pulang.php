<?php

include '../config/koneksi.php';

// =====================================
// CEK METHOD POST
// =====================================

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    // =====================================
    // AMBIL NIK
    // =====================================

    $nik = trim($_POST['nik']);

    // =====================================
    // VALIDASI INPUT KOSONG
    // =====================================

    if($nik == ''){

        echo "

        <script>

            alert('NIK wajib diisi!');

            window.location='../pages/absensi.php';

        </script>

        ";

        exit;

    }

    // =====================================
    // SET TIMEZONE
    // =====================================

    date_default_timezone_set('Asia/Jakarta');

    // =====================================
    // JAM & TANGGAL SEKARANG
    // =====================================

    $jam_pulang = date('H:i:s');

    $tanggal_sekarang = date('Y-m-d');

    // =====================================
    // CEK KARYAWAN BERDASARKAN NIK
    // =====================================

    $karyawan = mysqli_query($conn,

    "SELECT * FROM karyawan
    WHERE nik='$nik'"

    );

    // =====================================
    // JIKA QUERY ERROR
    // =====================================

    if(!$karyawan){

        die(mysqli_error($conn));

    }

    // =====================================
    // JIKA NIK TIDAK DITEMUKAN
    // =====================================

    if(mysqli_num_rows($karyawan) == 0){

        echo "

        <script>

            alert('NIK karyawan tidak ditemukan!');

            window.location='../pages/absensi.php';

        </script>

        ";

        exit;

    }

    // =====================================
    // AMBIL DATA KARYAWAN
    // =====================================

    $dataKaryawan = mysqli_fetch_array($karyawan);

    $karyawan_id = $dataKaryawan['id'];

    // =====================================
    // CARI ABSENSI TERAKHIR
    // YANG BELUM ABSEN PULANG
    // =====================================

    $cekAbsensi = mysqli_query($conn,

    "SELECT * FROM absensi

    WHERE karyawan_id='$karyawan_id'

    AND jam_pulang IS NULL

    ORDER BY id DESC
    LIMIT 1"

    );

    // =====================================
    // JIKA QUERY ERROR
    // =====================================

    if(!$cekAbsensi){

        die(mysqli_error($conn));

    }

    // =====================================
    // JIKA BELUM ABSEN MASUK
    // =====================================

    if(mysqli_num_rows($cekAbsensi) == 0){

        echo "

        <script>

            alert('Karyawan belum absen masuk atau sudah absen pulang!');

            window.location='../pages/absensi.php';

        </script>

        ";

        exit;

    }

    // =====================================
    // AMBIL DATA ABSENSI
    // =====================================

    $absensi = mysqli_fetch_array($cekAbsensi);

    // =====================================
    // CEK SUDAH ABSEN PULANG
    // =====================================

    if($absensi['jam_pulang'] != NULL){

        echo "

        <script>

            alert('Karyawan sudah absen pulang!');

            window.location='../pages/absensi.php';

        </script>

        ";

        exit;

    }

    // =====================================
    // AMBIL JAM MASUK
    // =====================================

    $jam_masuk = $absensi['jam_masuk'];

    // =====================================
    // KONVERSI KE TIMESTAMP
    // =====================================

    $jamMasuk = strtotime($jam_masuk);

    $jamPulang = strtotime($jam_pulang);

    // =====================================
    // FIX SHIFT MALAM
    // =====================================

    if($jamPulang < $jamMasuk){

        $jamPulang += 86400;

    }

    // =====================================
    // HITUNG SELISIH DETIK
    // =====================================

    $selisih = $jamPulang - $jamMasuk;

    // =====================================
    // VALIDASI JIKA ERROR
    // =====================================

    if($selisih < 0){

        $selisih = 0;

    }

    // =====================================
    // HITUNG JAM & MENIT
    // =====================================

    $jam = floor($selisih / 3600);

    $menit = floor(($selisih % 3600) / 60);

    // =====================================
    // FORMAT TOTAL KERJA
    // =====================================

    $totalKerja = $jam." Jam ".$menit." Menit";

    // =====================================
    // UPDATE DATA ABSENSI
    // =====================================

    $update = mysqli_query($conn,

    "UPDATE absensi SET

    jam_pulang='$jam_pulang',
    total_jam='$totalKerja'

    WHERE id='".$absensi['id']."'"

    );

    // =====================================
    // JIKA UPDATE BERHASIL
    // =====================================

    if($update){

        echo "

        <script>

            alert('Absen pulang berhasil!');

            window.location='../pages/absensi.php';

        </script>

        ";

    }else{

        die(mysqli_error($conn));

    }

}else{

    header('Location:../pages/absensi.php');
    exit;

}

?>