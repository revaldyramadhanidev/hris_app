<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

if($_SESSION['role'] != 'karyawan'){

    header("Location:../index.php");
    exit;

}

$karyawan_id = $_SESSION['karyawan_id'];

// =====================================
// DATA KARYAWAN + JABATAN
// =====================================

$dataKaryawan = mysqli_query($conn,

"SELECT
karyawan.*,
jabatan.nama_jabatan AS jabatan

FROM karyawan

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

WHERE karyawan.id='$karyawan_id'"

);

$karyawan = mysqli_fetch_array($dataKaryawan);

if(!$karyawan){

    echo "
    <script>
        alert('Data karyawan tidak ditemukan!');
        window.location='../login.php';
    </script>
    ";

    exit;

}

date_default_timezone_set('Asia/Jakarta');

$tanggal = date('Y-m-d');
$bulan = date('m');
$tahun = date('Y');

// =====================================
// CEK ABSENSI HARI INI
// =====================================

$cekAbsensi = mysqli_query($conn,

"SELECT * FROM absensi
WHERE karyawan_id='$karyawan_id'
AND tanggal='$tanggal'"

);

$absenHariIni = mysqli_fetch_array($cekAbsensi);

// =====================================
// RINGKASAN ABSENSI BULAN INI
// =====================================

$hadirBulanIni = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE karyawan_id='$karyawan_id'
    AND MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
    AND status='Hadir'")
);

$terlambatBulanIni = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE karyawan_id='$karyawan_id'
    AND MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
    AND status='Terlambat'")
);

$izinBulanIni = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE karyawan_id='$karyawan_id'
    AND MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
    AND status='Izin'")
);

$sakitBulanIni = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE karyawan_id='$karyawan_id'
    AND MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
    AND status='Sakit'")
);

// =====================================
// CUTI TERBARU
// =====================================

$cutiTerbaru = mysqli_query($conn,

"SELECT * FROM cuti
WHERE karyawan_id='$karyawan_id'
ORDER BY id DESC
LIMIT 5"

);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Dashboard Karyawan</title>

    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="../assets/style.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        .profile-photo{

            width:100px;
            height:100px;
            object-fit:cover;
            border-radius:50%;
            border:4px solid #2563eb;
            box-shadow:0 10px 25px rgba(37,99,235,0.35);
            background:#2563eb;

        }

        .profile-photo-wrapper{

            width:110px;
            height:110px;
            border-radius:50%;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:auto;

        }

        .summary-card{

            border:none;
            border-radius:20px;
            color:white;
            box-shadow:0 8px 20px rgba(0,0,0,0.10);
            transition:0.3s;

        }

        .summary-card:hover{

            transform:translateY(-5px);

        }

        .summary-card h3{

            font-weight:bold;
            margin-bottom:0;

        }

        .status-box{

            border-radius:20px;
            padding:25px;
            background:#f8fafc;

        }

        body.dark-mode .status-box{

            background:#334155 !important;
            color:white !important;

        }

        .badge-status{

            padding:8px 12px;
            border-radius:10px;
            font-size:12px;

        }

    </style>

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <div class="topbar">

        <div>

            <h3 class="fw-bold mb-1">
                Dashboard Karyawan
            </h3>

            <small>
                Selamat Datang,
                <?= $karyawan['nama'] ?>
            </small>

        </div>

        <div class="text-end">

            <b>
                <?= date('d F Y') ?>
            </b>

            <br>

            <small id="jamRealtime"></small>

        </div>

    </div>

    <!-- PROFILE -->

    <div class="card shadow border-0 mb-4">

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-md-2 text-center">

                    <div class="profile-photo-wrapper">

                        <?php if(isset($karyawan['foto']) && $karyawan['foto'] != NULL && $karyawan['foto'] != ''){ ?>

                            <img
                            src="../assets/uploads/<?= $karyawan['foto'] ?>"
                            class="profile-photo">

                        <?php }else{ ?>

                            <img
                            src="https://ui-avatars.com/api/?name=<?= urlencode($karyawan['nama']) ?>&background=2563eb&color=fff"
                            class="profile-photo">

                        <?php } ?>

                    </div>

                </div>

                <div class="col-md-10">

                    <h4 class="fw-bold mb-2">
                        <?= $karyawan['nama'] ?>
                    </h4>

                    <div class="row">

                        <div class="col-md-4 mb-2">

                            <small class="text-muted">
                                NIK
                            </small>

                            <h6>
                                <?= $karyawan['nik'] ?>
                            </h6>

                        </div>

                        <div class="col-md-4 mb-2">

                            <small class="text-muted">
                                Jabatan
                            </small>

                            <h6>
                                <?= ($karyawan['jabatan'] != NULL) ? $karyawan['jabatan'] : '-' ?>
                            </h6>

                        </div>

                        <div class="col-md-4 mb-2">

                            <small class="text-muted">
                                Sisa Cuti
                            </small>

                            <h6 class="text-success">
                                <?= $karyawan['jatah_cuti'] ?> Hari
                            </h6>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- RINGKASAN BULAN INI -->

    <div class="row">

        <div class="col-md-3 mb-4">

            <div class="card bg-success summary-card">

                <div class="card-body">

                    <h6>Hadir Bulan Ini</h6>

                    <h3><?= $hadirBulanIni ?></h3>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card bg-warning summary-card">

                <div class="card-body">

                    <h6>Terlambat</h6>

                    <h3><?= $terlambatBulanIni ?></h3>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card bg-info summary-card">

                <div class="card-body">

                    <h6>Izin</h6>

                    <h3><?= $izinBulanIni ?></h3>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card bg-primary summary-card">

                <div class="card-body">

                    <h6>Sakit</h6>

                    <h3><?= $sakitBulanIni ?></h3>

                </div>

            </div>

        </div>

    </div>

    <!-- STATUS HARI INI -->

    <div class="card shadow border-0 mb-4">

        <div class="card-body">

            <h5 class="mb-4">
                Status Absensi Hari Ini
            </h5>

            <div class="status-box">

                <?php if(!$absenHariIni){ ?>

                    <h5 class="text-danger">
                        <i class="fa-solid fa-circle-xmark"></i>
                        Kamu belum absen hari ini
                    </h5>

                    <p class="mb-0">
                        Silakan lakukan absen masuk terlebih dahulu.
                    </p>

                <?php }elseif($absenHariIni && $absenHariIni['jam_pulang'] == NULL){ ?>

                    <h5 class="text-success">
                        <i class="fa-solid fa-circle-check"></i>
                        Kamu sudah absen masuk
                    </h5>

                    <p class="mb-0">
                        Jam masuk:
                        <b><?= $absenHariIni['jam_masuk'] ?></b>.
                        Jangan lupa absen pulang.
                    </p>

                <?php }else{ ?>

                    <h5 class="text-primary">
                        <i class="fa-solid fa-circle-check"></i>
                        Absensi hari ini selesai
                    </h5>

                    <p class="mb-0">
                        Masuk:
                        <b><?= $absenHariIni['jam_masuk'] ?></b>
                        |
                        Pulang:
                        <b><?= $absenHariIni['jam_pulang'] ?></b>
                    </p>

                <?php } ?>

            </div>

        </div>

    </div>

    <!-- ABSENSI -->

    <div class="row">

        <div class="col-md-6 mb-4">

            <div class="card shadow border-0 h-100">

                <div class="card-body text-center">

                    <h5 class="mb-4">
                        Absen Masuk
                    </h5>

                    <?php if(!$absenHariIni){ ?>

                    <form action="../proses/absen_masuk_karyawan.php"
                    method="POST"
                    onsubmit="return confirmAbsenMasuk()">

                        <button class="btn btn-success btn-lg w-100">

                            <i class="fa-solid fa-right-to-bracket"></i>

                            Absen Masuk

                        </button>

                    </form>

                    <?php }else{ ?>

                        <div class="alert alert-success">

                            Anda sudah absen masuk
                            pukul
                            <b>
                                <?= $absenHariIni['jam_masuk'] ?>
                            </b>

                        </div>

                    <?php } ?>

                </div>

            </div>

        </div>

        <div class="col-md-6 mb-4">

            <div class="card shadow border-0 h-100">

                <div class="card-body text-center">

                    <h5 class="mb-4">
                        Absen Pulang
                    </h5>

                    <?php if($absenHariIni && $absenHariIni['jam_pulang'] == NULL){ ?>

                    <form action="../proses/absen_pulang_karyawan.php"
                    method="POST"
                    onsubmit="return confirmAbsenPulang()">

                        <button class="btn btn-danger btn-lg w-100">

                            <i class="fa-solid fa-right-from-bracket"></i>

                            Absen Pulang

                        </button>

                    </form>

                    <?php }elseif($absenHariIni && $absenHariIni['jam_pulang'] != NULL){ ?>

                        <div class="alert alert-primary">

                            Anda sudah absen pulang
                            pukul
                            <b>
                                <?= $absenHariIni['jam_pulang'] ?>
                            </b>

                        </div>

                    <?php }else{ ?>

                        <div class="alert alert-warning">

                            Silahkan absen masuk terlebih dahulu

                        </div>

                    <?php } ?>

                </div>

            </div>

        </div>

    </div>

    <!-- RIWAYAT ABSENSI -->

    <div class="table-container mb-4">

        <h5 class="mb-4">
            Riwayat Absensi Saya
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark text-center">

                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    <?php

                    $riwayat = mysqli_query($conn,

                    "SELECT * FROM absensi
                    WHERE karyawan_id='$karyawan_id'
                    ORDER BY id DESC
                    LIMIT 10"

                    );

                    $no = 1;

                    if(mysqli_num_rows($riwayat) == 0){

                    ?>

                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada riwayat absensi
                        </td>
                    </tr>

                    <?php } ?>

                    <?php while($d = mysqli_fetch_array($riwayat)){ ?>

                    <tr>

                        <td class="text-center"><?= $no++ ?></td>

                        <td class="text-center"><?= $d['tanggal'] ?></td>

                        <td class="text-center text-success fw-bold">
                            <?= $d['jam_masuk'] ?>
                        </td>

                        <td class="text-center text-danger fw-bold">

                            <?php
                            if($d['jam_pulang'] == NULL){
                                echo "Belum Pulang";
                            }else{
                                echo $d['jam_pulang'];
                            }
                            ?>

                        </td>

                        <td class="text-center">

                            <?php
                            if($d['status'] == 'Hadir'){
                                echo "<span class='badge bg-success badge-status'>Hadir</span>";
                            }elseif($d['status'] == 'Terlambat'){
                                echo "<span class='badge bg-warning text-dark badge-status'>Terlambat</span>";
                            }elseif($d['status'] == 'Izin'){
                                echo "<span class='badge bg-info badge-status'>Izin</span>";
                            }elseif($d['status'] == 'Sakit'){
                                echo "<span class='badge bg-primary badge-status'>Sakit</span>";
                            }else{
                                echo "<span class='badge bg-danger badge-status'>".$d['status']."</span>";
                            }
                            ?>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- RIWAYAT CUTI -->

    <div class="table-container">

        <h5 class="mb-4">
            Riwayat Cuti Terbaru
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark text-center">

                    <tr>
                        <th>No</th>
                        <th>Jenis Cuti</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Total Hari</th>
                        <th>Status</th>
                        <th>Catatan Approval</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    if(mysqli_num_rows($cutiTerbaru) == 0){
                    ?>

                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada riwayat cuti
                        </td>
                    </tr>

                    <?php } ?>

                    <?php while($c = mysqli_fetch_array($cutiTerbaru)){ ?>

                    <tr>

                        <td class="text-center"><?= $no++ ?></td>

                        <td class="text-center"><?= $c['jenis_cuti'] ?></td>

                        <td class="text-center"><?= $c['tanggal_mulai'] ?></td>

                        <td class="text-center"><?= $c['tanggal_selesai'] ?></td>

                        <td class="text-center">
                            <span class="badge bg-primary badge-status">
                                <?= $c['total_hari'] ?> Hari
                            </span>
                        </td>

                        <td class="text-center">

                            <?php
                            if($c['status'] == 'Pending'){
                                echo "<span class='badge bg-warning text-dark badge-status'>Pending</span>";
                            }elseif($c['status'] == 'Disetujui'){
                                echo "<span class='badge bg-success badge-status'>Disetujui</span>";
                            }elseif($c['status'] == 'Ditolak'){
                                echo "<span class='badge bg-danger badge-status'>Ditolak</span>";
                            }else{
                                echo "<span class='badge bg-secondary badge-status'>".$c['status']."</span>";
                            }
                            ?>

                        </td>

                        <td>

                            <?php if($c['status'] == 'Pending'){ ?>

                                <span class="text-muted">
                                    Belum diproses
                                </span>

                            <?php }else{ ?>

                                <small class="text-muted d-block">
                                    Diproses oleh:
                                </small>

                                <b>
                                    <?= ($c['approved_by'] != NULL) ? $c['approved_by'] : '-' ?>
                                </b>

                                <br>

                                <small class="text-muted">
                                    <?= ($c['approved_at'] != NULL) ? $c['approved_at'] : '-' ?>
                                </small>

                                <?php if($c['catatan_approval'] != NULL && $c['catatan_approval'] != ''){ ?>

                                    <div class="mt-2 p-2 rounded"
                                    style="background:#f1f5f9;border:1px solid #cbd5e1;">

                                        <small>
                                            <?= $c['catatan_approval'] ?>
                                        </small>

                                    </div>

                                <?php } ?>

                            <?php } ?>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

function updateJam(){

    const now = new Date();

    document.getElementById('jamRealtime').innerHTML =
    now.toLocaleString();

}

function confirmAbsenMasuk(){

    const now = new Date();

    const jam = now.toLocaleTimeString('id-ID');

    return confirm(
        'Apakah kamu yakin ingin absen masuk pada jam ' + jam + '?'
    );

}

function confirmAbsenPulang(){

    const now = new Date();

    const jam = now.toLocaleTimeString('id-ID');

    return confirm(
        'Apakah kamu yakin ingin absen pulang pada jam ' + jam + '?'
    );

}

setInterval(updateJam,1000);

updateJam();

</script>

</body>
</html>