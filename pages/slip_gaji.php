<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

if(!isset($_GET['id'])){

    header("Location:penggajian.php");
    exit;

}

$id = $_GET['id'];

$data = mysqli_query($conn,

"SELECT
karyawan.*,
jabatan.nama_jabatan,
jabatan.tunjangan

FROM karyawan

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

WHERE karyawan.id='$id'"

);

$d = mysqli_fetch_array($data);

if(!$d){

    echo "
    <script>
        alert('Data karyawan tidak ditemukan!');
        window.location='penggajian.php';
    </script>
    ";

    exit;

}

// HITUNG ABSENSI

$alpa = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE karyawan_id='$id'
    AND status='Alpa'")
);

$terlambat = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE karyawan_id='$id'
    AND status='Terlambat'")
);

$hadir = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE karyawan_id='$id'
    AND status='Hadir'")
);

$izin = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE karyawan_id='$id'
    AND status='Izin'")
);

$sakit = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE karyawan_id='$id'
    AND status='Sakit'")
);

// POTONGAN

$potongan_alpa = $alpa * 50000;

$potongan_terlambat = $terlambat * 25000;

$total_potongan =
$potongan_alpa +
$potongan_terlambat;

// TOTAL GAJI

$gaji_pokok = $d['gaji_pokok'];

$tunjangan = $d['tunjangan'];

$total_gaji =
$gaji_pokok +
$tunjangan -
$total_potongan;

?>

<!DOCTYPE html>
<html>
<head>

    <title>Slip Gaji - <?= $d['nama'] ?></title>

    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>

        body{
            background:#f1f5f9;
            font-family:Arial, sans-serif;
        }

        .slip{
            max-width:850px;
            margin:40px auto;
            background:white;
            padding:45px;
            border-radius:18px;
            box-shadow:0 10px 30px rgba(0,0,0,0.12);
        }

        .kop{
            text-align:center;
            border-bottom:3px solid #2563eb;
            padding-bottom:20px;
            margin-bottom:30px;
        }

        .kop h2{
            margin:0;
            font-weight:bold;
            color:#1e3a8a;
        }

        .kop p{
            margin:5px 0 0;
            color:#64748b;
        }

        .section-title{
            background:#2563eb;
            color:white;
            padding:10px 15px;
            border-radius:10px;
            font-weight:bold;
            margin:25px 0 15px;
        }

        .table th{
            width:260px;
        }

        .total-box{
            background:#ecfdf5;
            border:2px solid #22c55e;
            border-radius:15px;
            padding:20px;
            text-align:right;
            margin-top:25px;
        }

        .total-box h3{
            color:#15803d;
            font-weight:bold;
            margin:0;
        }

        .signature{
            margin-top:60px;
            text-align:right;
        }

        .btn-area{
            max-width:850px;
            margin:20px auto 40px;
            display:flex;
            justify-content:space-between;
            gap:10px;
        }

        @media print{

            body{
                background:white;
            }

            .slip{
                box-shadow:none;
                margin:0;
                max-width:100%;
                border-radius:0;
            }

            .btn-area{
                display:none;
            }

        }

    </style>

</head>
<body>

<div class="slip">

    <div class="kop">

        <h2>
            SLIP GAJI KARYAWAN
        </h2>

        <p>
            Human Resource Information System
        </p>

        <p>
            Periode: <?= date('F Y') ?>
        </p>

    </div>

    <div class="section-title">
        Data Karyawan
    </div>

    <table class="table table-borderless">

        <tr>
            <th>NIK</th>
            <td>: <?= $d['nik'] ?></td>
        </tr>

        <tr>
            <th>Nama Karyawan</th>
            <td>: <?= $d['nama'] ?></td>
        </tr>

        <tr>
            <th>Jabatan</th>
            <td>: <?= $d['nama_jabatan'] ?></td>
        </tr>

    </table>

    <div class="section-title">
        Rincian Penghasilan
    </div>

    <table class="table table-bordered">

        <tr>
            <th>Gaji Pokok</th>
            <td class="text-end">
                Rp <?= number_format($gaji_pokok,0,',','.') ?>
            </td>
        </tr>

        <tr>
            <th>Tunjangan</th>
            <td class="text-end">
                Rp <?= number_format($tunjangan,0,',','.') ?>
            </td>
        </tr>

    </table>

    <div class="section-title">
        Rekap Absensi & Potongan
    </div>

    <table class="table table-bordered text-center">

        <thead class="table-dark">

            <tr>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpa</th>
                <th>Terlambat</th>
            </tr>

        </thead>

        <tbody>

            <tr>
                <td><?= $hadir ?></td>
                <td><?= $izin ?></td>
                <td><?= $sakit ?></td>
                <td><?= $alpa ?></td>
                <td><?= $terlambat ?></td>
            </tr>

        </tbody>

    </table>

    <table class="table table-bordered">

        <tr>
            <th>Potongan Alpa</th>
            <td class="text-end">
                Rp <?= number_format($potongan_alpa,0,',','.') ?>
            </td>
        </tr>

        <tr>
            <th>Potongan Terlambat</th>
            <td class="text-end">
                Rp <?= number_format($potongan_terlambat,0,',','.') ?>
            </td>
        </tr>

        <tr>
            <th>Total Potongan</th>
            <td class="text-end text-danger fw-bold">
                Rp <?= number_format($total_potongan,0,',','.') ?>
            </td>
        </tr>

    </table>

    <div class="total-box">

        <small>Total Gaji Diterima</small>

        <h3>
            Rp <?= number_format($total_gaji,0,',','.') ?>
        </h3>

    </div>

    <div class="signature">

        <p>
            Tangerang, <?= date('d F Y') ?>
        </p>

        <br><br><br>

        <p>
            <b>HRD</b>
        </p>

    </div>

</div>

<div class="btn-area">

    <a href="penggajian.php" class="btn btn-secondary">
        Kembali
    </a>

    <button onclick="window.print()" class="btn btn-primary">
        Print Slip Gaji
    </button>

</div>

</body>
</html>