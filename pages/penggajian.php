<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

// FILTER BULAN

$bulan = isset($_GET['bulan'])
? $_GET['bulan']
: date('Y-m');

// QUERY DATA KARYAWAN

$data = mysqli_query($conn,

"SELECT

karyawan.*,
jabatan.nama_jabatan,
jabatan.tunjangan

FROM karyawan

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

ORDER BY karyawan.nama ASC"

);

// TOTAL KARYAWAN

$totalKaryawan = mysqli_num_rows($data);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Penggajian Karyawan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="../assets/style.css">

    <link rel="stylesheet"
    href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <?php include '../assets/sweetalert.php'; ?>

    <style>

        body{
            background:#f4f6f9;
        }

        .card-summary{
            border:none;
            border-radius:18px;
        }

        .table-container{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .table th{
            font-size:14px;
            white-space:nowrap;
            vertical-align:middle;
        }

        .table td{
            font-size:14px;
            vertical-align:middle;
        }

        .badge-jabatan{
            padding:8px 14px;
            border-radius:10px;
            font-size:13px;
        }

        .nominal{
            white-space:nowrap;
            text-align:right;
            font-weight:600;
        }

        .btn-slip{
            border-radius:10px;
            font-size:13px;
            padding:6px 12px;
        }

        .table-hover tbody tr:hover{
            background:#f8f9fa;
            transition:0.2s;
        }

        .empty-data{
            padding:60px 20px;
        }

        .empty-data img{
            width:90px;
            margin-bottom:15px;
            opacity:0.7;
        }

    </style>

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <!-- TOPBAR -->

    <div class="topbar d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="fw-bold mb-1">
                Penggajian Karyawan
            </h4>

            <small class="text-muted">

                Periode :
                <?= date('F Y', strtotime($bulan)) ?>

            </small>

        </div>

        <a href="penggajian.php"
        class="btn btn-primary">

            Refresh

        </a>

    </div>

    <!-- FILTER BULAN -->

    <form method="GET" class="row mb-4">

        <div class="col-md-3">

            <label class="form-label">
                Pilih Bulan
            </label>

            <input
            type="month"
            name="bulan"
            class="form-control"
            value="<?= $bulan ?>">

        </div>

        <div class="col-md-2 d-flex align-items-end">

            <button class="btn btn-primary w-100">

                Filter

            </button>

        </div>

    </form>

    <!-- CARD SUMMARY -->

    <div class="row mb-4">

        <div class="col-md-4 mb-3">

            <div class="card card-summary shadow-sm">

                <div class="card-body">

                    <h6 class="text-muted">
                        Total Karyawan
                    </h6>

                    <h2 class="fw-bold text-primary">
                        <?= $totalKaryawan ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card card-summary shadow-sm">

                <div class="card-body">

                    <h6 class="text-muted">
                        Potongan Alpa
                    </h6>

                    <h2 class="fw-bold text-danger">
                        Rp 300.000
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card card-summary shadow-sm">

                <div class="card-body">

                    <h6 class="text-muted">
                        Potongan Terlambat
                    </h6>

                    <h2 class="fw-bold text-warning">
                        Rp 25.000
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- TABEL -->

    <div class="table-container">

        <div class="table-responsive">

            <table id="tabelPenggajian"
            class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Alpa</th>
                        <th>Terlambat</th>
                        <th>Potongan</th>
                        <th>Total Gaji</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $no = 1;
                $adaData = false;

                mysqli_data_seek($data,0);

                while($d = mysqli_fetch_array($data)){

                    $id = $d['id'];

                    // CEK ABSENSI BULAN INI

                    $cekAbsensi = mysqli_num_rows(

                        mysqli_query($conn,

                        "SELECT *
                        FROM absensi
                        WHERE karyawan_id='$id'
                        AND DATE_FORMAT(tanggal,'%Y-%m')='$bulan'"

                        )

                    );

                    // JIKA TIDAK ADA ABSENSI
                    // LEWATI DATA

                    if($cekAbsensi == 0){

                        continue;

                    }

                    $adaData = true;

                    // HITUNG ALPA

                    $qAlpa = mysqli_query($conn,

                    "SELECT COUNT(*) as total
                    FROM absensi
                    WHERE karyawan_id='$id'
                    AND status='Alpa'
                    AND DATE_FORMAT(tanggal,'%Y-%m')='$bulan'"

                    );

                    $dAlpa = mysqli_fetch_array($qAlpa);

                    $alpa = $dAlpa['total'];

                    // HITUNG TERLAMBAT

                    $qTerlambat = mysqli_query($conn,

                    "SELECT COUNT(*) as total
                    FROM absensi
                    WHERE karyawan_id='$id'
                    AND status='Terlambat'
                    AND DATE_FORMAT(tanggal,'%Y-%m')='$bulan'"

                    );

                    $dTerlambat = mysqli_fetch_array($qTerlambat);

                    $terlambat = $dTerlambat['total'];

                    // HITUNG POTONGAN

                    $potonganAlpa =
                    $alpa * 300000;

                    $potonganTerlambat =
                    $terlambat * 25000;

                    $totalPotongan =
                    $potonganAlpa +
                    $potonganTerlambat;

                    // TOTAL GAJI

                    $totalGaji =
                    $d['gaji_pokok']
                    +
                    $d['tunjangan']
                    -
                    $totalPotongan;

                ?>

                    <tr>

                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <td class="fw-semibold">
                            <?= $d['nama'] ?>
                        </td>

                        <td class="text-center">

                            <span class="badge bg-primary badge-jabatan">

                                <?= $d['nama_jabatan'] ?>

                            </span>

                        </td>

                        <td class="nominal text-primary">

                            Rp <?= number_format($d['gaji_pokok'],0,',','.') ?>

                        </td>

                        <td class="nominal text-info">

                            Rp <?= number_format($d['tunjangan'],0,',','.') ?>

                        </td>

                        <td class="text-center">

                            <span class="badge bg-danger">

                                <?= $alpa ?> Hari

                            </span>

                        </td>

                        <td class="text-center">

                            <span class="badge bg-warning text-dark">

                                <?= $terlambat ?> Hari

                            </span>

                        </td>

                        <td class="nominal text-danger">

                            Rp <?= number_format($totalPotongan,0,',','.') ?>

                        </td>

                        <td class="nominal text-success fw-bold">

                            Rp <?= number_format($totalGaji,0,',','.') ?>

                        </td>

                        <td class="text-center">

                            <a href="slip_gaji.php?id=<?= $d['id'] ?>&bulan=<?= $bulan ?>"
                            class="btn btn-success btn-sm btn-slip">

                                Slip Gaji

                            </a>

                        </td>

                    </tr>

                <?php } ?>

                <?php if(!$adaData){ ?>

<tr>

    <td class="text-center">-</td>
    <td class="text-center">Tidak Ada Data</td>
    <td class="text-center">-</td>
    <td class="text-center">-</td>
    <td class="text-center">-</td>
    <td class="text-center">-</td>
    <td class="text-center">-</td>
    <td class="text-center">-</td>
    <td class="text-center text-danger fw-bold">
        Data Belum Tersedia
    </td>
    <td class="text-center">-</td>

</tr>

<?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function(){

    $('#tabelPenggajian').DataTable({

        responsive:true,
        pageLength:10,

        language:{

            search:"Cari :",
            lengthMenu:"Tampilkan _MENU_ data",
            zeroRecords:"Data tidak ditemukan",
            info:"Menampilkan _START_ - _END_ dari _TOTAL_ data",

            paginate:{

                previous:"Prev",
                next:"Next"

            }

        }

    });

});

</script>

</body>
</html>
