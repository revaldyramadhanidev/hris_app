<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

// ==========================
// AKSES ROLE
// ==========================

if(
    $_SESSION['role'] != 'superadmin'
    &&
    $_SESSION['role'] != 'hrd'
    &&
    $_SESSION['role'] != 'manager'
){

    echo "
    <script>
        alert('Anda tidak memiliki akses ke halaman ini!');
        window.location='../index.php';
    </script>
    ";

    exit;

}

// ==========================
// FILTER BULAN & TAHUN
// ==========================

$bulan = isset($_GET['bulan'])
? $_GET['bulan']
: date('m');

$tahun = isset($_GET['tahun'])
? $_GET['tahun']
: date('Y');

$namaBulan = date('F', mktime(0,0,0,$bulan,1));

// ==========================
// QUERY REKAP ABSENSI
// ==========================

$data = mysqli_query($conn,

"SELECT

karyawan.id,
karyawan.nik,
karyawan.nama,
jabatan.nama_jabatan,

SUM(
CASE
WHEN absensi.status='Hadir'
THEN 1 ELSE 0
END
) AS hadir,

SUM(
CASE
WHEN absensi.status='Terlambat'
THEN 1 ELSE 0
END
) AS terlambat,

SUM(
CASE
WHEN absensi.status='Izin'
THEN 1 ELSE 0
END
) AS izin,

SUM(
CASE
WHEN absensi.status='Sakit'
THEN 1 ELSE 0
END
) AS sakit,

SUM(
CASE
WHEN absensi.status='Alpa'
THEN 1 ELSE 0
END
) AS alpa,

COUNT(absensi.id) AS total_absensi,

ROUND(

SUM(

CASE

WHEN absensi.jam_pulang IS NOT NULL
AND absensi.jam_masuk IS NOT NULL

THEN

TIME_TO_SEC(
TIMEDIFF(
absensi.jam_pulang,
absensi.jam_masuk
)
)

ELSE 0

END

) / 3600

,1) AS total_jam_kerja

FROM absensi

LEFT JOIN karyawan
ON absensi.karyawan_id = karyawan.id

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

WHERE MONTH(absensi.tanggal)='$bulan'
AND YEAR(absensi.tanggal)='$tahun'

GROUP BY
karyawan.id,
karyawan.nik,
karyawan.nama,
jabatan.nama_jabatan

ORDER BY karyawan.nama ASC"

);

if(!$data){

    die(mysqli_error($conn));

}

// ==========================
// TOTAL RINGKASAN
// ==========================

$totalHadir = 0;
$totalTerlambat = 0;
$totalIzin = 0;
$totalSakit = 0;
$totalAlpa = 0;
$totalAbsensi = 0;
$totalJamKerja = 0;

$rekapData = array();

while($row = mysqli_fetch_array($data)){

    $rekapData[] = $row;

    $totalHadir += $row['hadir'];
    $totalTerlambat += $row['terlambat'];
    $totalIzin += $row['izin'];
    $totalSakit += $row['sakit'];
    $totalAlpa += $row['alpa'];
    $totalAbsensi += $row['total_absensi'];
    $totalJamKerja += $row['total_jam_kerja'];

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Rekap Absensi</title>

    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="../assets/style.css">

    <style>

        body{
            background:#f4f6f9;
        }

        .card{
            border:none;
            border-radius:20px;
        }

        .summary-card{
            border:none;
            border-radius:20px;
            color:white;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .summary-card h3{
            font-weight:bold;
            margin-bottom:0;
        }

        .table-container{
            background:white;
            border-radius:20px;
            padding:25px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .table thead th{
            vertical-align:middle;
        }

        .badge-custom{
            padding:7px 12px;
            border-radius:10px;
            font-size:12px;
        }

        .print-header{
            display:none;
        }

        .print-footer{
            display:none;
        }

        @media print{

            .btn,
            form,
            .sidebar,
            .topbar,
            .filter-card,
            .summary-section{
                display:none !important;
            }

            body{
                background:white;
            }

            .content{
                margin:0 !important;
                padding:0 !important;
            }

            .table-container{
                box-shadow:none;
                border-radius:0;
                padding:0;
            }

            .print-header{
                display:block;
                text-align:center;
                margin-bottom:25px;
                border-bottom:3px solid #111827;
                padding-bottom:15px;
            }

            .print-header h2{
                font-weight:bold;
                margin-bottom:5px;
            }

            .print-footer{
                display:block;
                margin-top:50px;
                text-align:right;
            }

            .table{
                font-size:12px;
            }

            .table th{
                background:#111827 !important;
                color:white !important;
                -webkit-print-color-adjust:exact;
                print-color-adjust:exact;
            }

            .badge{
                color:black !important;
                background:none !important;
                border:1px solid #333;
            }

        }

    </style>

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <!-- TOPBAR -->

    <div class="topbar d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

        <div>

            <h4 class="fw-bold m-0">
                Rekap Absensi Bulanan
            </h4>

            <small class="text-muted">
                Periode <?= $namaBulan ?> <?= $tahun ?>
            </small>

        </div>

        <div class="d-flex gap-2 flex-wrap">

            <a href="cetak_rekap.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>"
            class="btn btn-danger">

                🖨 Cetak PDF

            </a>

            <a href="export_excel.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>"
            class="btn btn-success">

                📊 Download Excel

            </a>

            <a href="rekap_absensi.php"
            class="btn btn-primary">

                🔄 Refresh

            </a>

        </div>

    </div>

    <!-- FILTER -->

    <div class="card shadow mb-4 filter-card">

        <div class="card-body">

            <form method="GET">

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Bulan
                        </label>

                        <select
                        name="bulan"
                        class="form-select">

                            <?php

                            for($i=1; $i<=12; $i++){

                            $value = sprintf('%02d',$i);

                            ?>

                            <option
                            value="<?= $value ?>"
                            <?= ($bulan == $value) ? 'selected' : '' ?>>

                                <?= date('F', mktime(0,0,0,$i,1)) ?>

                            </option>

                            <?php } ?>

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Tahun
                        </label>

                        <input
                        type="number"
                        name="tahun"
                        class="form-control"
                        value="<?= $tahun ?>"
                        required>

                    </div>

                    <div class="col-md-4 mb-3 d-flex align-items-end">

                        <button class="btn btn-success w-100">

                            Tampilkan Rekap

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- RINGKASAN -->

    <div class="row summary-section">

        <div class="col-md-3 mb-4">

            <div class="card bg-success summary-card">

                <div class="card-body">

                    <h6>Total Hadir</h6>

                    <h3><?= $totalHadir ?></h3>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card bg-warning summary-card">

                <div class="card-body">

                    <h6>Total Terlambat</h6>

                    <h3><?= $totalTerlambat ?></h3>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card bg-danger summary-card">

                <div class="card-body">

                    <h6>Total Alpa</h6>

                    <h3><?= $totalAlpa ?></h3>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card bg-primary summary-card">

                <div class="card-body">

                    <h6>Total Jam Kerja</h6>

                    <h3><?= $totalJamKerja ?> Jam</h3>

                </div>

            </div>

        </div>

    </div>

    <!-- PRINT HEADER -->

    <div class="print-header">

        <h2>
            REKAP ABSENSI BULANAN
        </h2>

        <p>
            Human Resource Information System
        </p>

        <p>
            Periode: <?= $namaBulan ?> <?= $tahun ?>
        </p>

    </div>

    <!-- TABEL REKAP -->

    <div class="table-container">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>

                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Hadir</th>
                        <th>Terlambat</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Alpa</th>
                        <th>Total Absensi</th>
                        <th>Total Jam Kerja</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $no = 1;

                    if(count($rekapData) == 0){

                    ?>

                    <tr>

                        <td colspan="11"
                        class="text-center text-muted">

                            Belum ada data absensi pada periode ini

                        </td>

                    </tr>

                    <?php } ?>

                    <?php foreach($rekapData as $d){ ?>

                    <tr class="text-center">

                        <td>
                            <?= $no++ ?>
                        </td>

                        <td>
                            <?= $d['nik'] ?>
                        </td>

                        <td class="text-start fw-semibold">
                            <?= $d['nama'] ?>
                        </td>

                        <td>
                            <?= ($d['nama_jabatan'] != NULL) ? $d['nama_jabatan'] : '-' ?>
                        </td>

                        <td>
                            <span class="badge bg-success badge-custom">
                                <?= $d['hadir'] ?>
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-warning text-dark badge-custom">
                                <?= $d['terlambat'] ?>
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-info badge-custom">
                                <?= $d['izin'] ?>
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-primary badge-custom">
                                <?= $d['sakit'] ?>
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-danger badge-custom">
                                <?= $d['alpa'] ?>
                            </span>
                        </td>

                        <td>
                            <span class="fw-bold">
                                <?= $d['total_absensi'] ?>
                            </span>
                        </td>

                        <td>
                            <span class="fw-bold text-primary">
                                <?= $d['total_jam_kerja'] ?> Jam
                            </span>
                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

                <?php if(count($rekapData) > 0){ ?>

                <tfoot class="table-light text-center fw-bold">

                    <tr>

                        <td colspan="4">
                            TOTAL
                        </td>

                        <td><?= $totalHadir ?></td>
                        <td><?= $totalTerlambat ?></td>
                        <td><?= $totalIzin ?></td>
                        <td><?= $totalSakit ?></td>
                        <td><?= $totalAlpa ?></td>
                        <td><?= $totalAbsensi ?></td>
                        <td><?= $totalJamKerja ?> Jam</td>

                    </tr>

                </tfoot>

                <?php } ?>

            </table>

        </div>

    </div>

    <div class="print-footer">

        <p>
            Tangerang, <?= date('d F Y') ?>
        </p>

        <br><br><br>

        <p>
            HRD
        </p>

    </div>

</div>

</body>
</html>