<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

date_default_timezone_set('Asia/Jakarta');

$data = mysqli_query($conn,

"SELECT

absensi.*,
karyawan.nama,
karyawan.nik,
jabatan.nama_jabatan

FROM absensi

LEFT JOIN karyawan
ON absensi.karyawan_id = karyawan.id

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

ORDER BY absensi.tanggal DESC"

);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Cetak Rekap Absensi</title>

    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <style>

        body{
            background:#f1f5f9;
            font-family:Arial;
        }

        .container-print{

            max-width:1200px;
            margin:30px auto;

            background:white;

            padding:40px;

            border-radius:15px;

            box-shadow:0 5px 20px rgba(0,0,0,0.1);

        }

        .kop{

            text-align:center;

            border-bottom:3px solid #2563eb;

            padding-bottom:20px;

            margin-bottom:30px;

        }

        .kop h2{

            font-weight:bold;
            color:#1e3a8a;

        }

        .table th{

            background:#1e293b !important;
            color:white !important;

            text-align:center;

        }

        .badge{

            padding:8px 12px;
            border-radius:10px;

        }

        .btn-print{

            margin-top:20px;

        }

        @media print{

            .btn-print{
                display:none;
            }

            body{
                background:white;
            }

            .container-print{

                box-shadow:none;
                margin:0;
                max-width:100%;
                border-radius:0;

            }

        }

    </style>

</head>
<body>

<div class="container-print">

    <!-- HEADER -->

    <div class="kop">

        <h2>
            REKAP ABSENSI KARYAWAN
        </h2>

        <p>
            Human Resource Information System
        </p>

        <p>
            Dicetak pada:
            <?= date('d F Y H:i:s') ?>
        </p>

    </div>

    <!-- TABEL -->

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead>

                <tr>

                    <th>No</th>
                    <th>Tanggal</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $no = 1;

                if(mysqli_num_rows($data) == 0){

                ?>

                <tr>

                    <td colspan="8"
                    class="text-center text-muted">

                        Belum ada data absensi

                    </td>

                </tr>

                <?php } ?>

                <?php while($d = mysqli_fetch_array($data)){ ?>

                <tr>

                    <td class="text-center">
                        <?= $no++ ?>
                    </td>

                    <td class="text-center">
                        <?= $d['tanggal'] ?>
                    </td>

                    <td>
                        <?= $d['nik'] ?>
                    </td>

                    <td>
                        <?= $d['nama'] ?>
                    </td>

                    <td>
                        <?= $d['nama_jabatan'] ?>
                    </td>

                    <td class="text-success fw-bold text-center">
                        <?= $d['jam_masuk'] ?>
                    </td>

                    <td class="text-danger fw-bold text-center">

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

                            echo "<span class='badge bg-success'>Hadir</span>";

                        }elseif($d['status'] == 'Terlambat'){

                            echo "<span class='badge bg-warning text-dark'>Terlambat</span>";

                        }elseif($d['status'] == 'Izin'){

                            echo "<span class='badge bg-info'>Izin</span>";

                        }elseif($d['status'] == 'Sakit'){

                            echo "<span class='badge bg-primary'>Sakit</span>";

                        }else{

                            echo "<span class='badge bg-danger'>Alpa</span>";

                        }

                        ?>

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

    <!-- FOOTER -->

    <div class="mt-5 text-end">

        <p>

            Tangerang,
            <?= date('d F Y') ?>

        </p>

        <br><br><br>

        <p>
            HRD
        </p>

    </div>

    <!-- BUTTON -->

    <div class="btn-print">

        <button
        onclick="window.print()"
        class="btn btn-primary">

            Print / Save PDF

        </button>

        <a href="rekap_absensi.php"
        class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>

</body>
</html>