<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

$data = mysqli_query($conn,

"SELECT
absensi.*,
karyawan.nama,
karyawan.nik

FROM absensi

LEFT JOIN karyawan
ON absensi.karyawan_id = karyawan.id

ORDER BY absensi.id DESC"

);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Absensi Karyawan</title>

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

        .table-container{
            background:white;
            padding:25px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .card-form{
            border:none;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .badge-shift{
            padding:7px 12px;
            border-radius:10px;
            font-size:12px;
        }

        .jam-box{
            font-weight:600;
            white-space:nowrap;
        }

        .table th{
            vertical-align:middle;
            white-space:nowrap;
        }

        .table td{
            vertical-align:middle;
        }

    </style>

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <!-- TOPBAR -->

    <div class="topbar d-flex justify-content-between align-items-center mb-4">

        <h4 class="fw-bold">
            Absensi Karyawan
        </h4>

        <a href="absensi.php"
        class="btn btn-primary">

            Refresh

        </a>

    </div>

    <!-- ========================= -->
    <!-- ABSEN MASUK -->
    <!-- ========================= -->

    <div class="card card-form mb-4">

        <div class="card-body">

            <h5 class="fw-bold text-success mb-4">

                Absen Masuk

            </h5>

            <form action="../proses/tambah_absensi.php"
            method="POST">

                <div class="row">

                    <!-- NIK -->

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            NIK Karyawan
                        </label>

                        <input
                        type="number"
                        name="nik"
                        id="nik_masuk"
                        class="form-control"
                        placeholder="Masukkan NIK"
                        required>

                    </div>

                    <!-- NAMA -->

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Nama Karyawan
                        </label>

                        <input
                        type="text"
                        id="nama_masuk"
                        class="form-control"
                        placeholder="Nama otomatis muncul"
                        readonly>

                    </div>

                    <!-- TANGGAL -->

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Tanggal
                        </label>

                        <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="<?= date('Y-m-d') ?>"
                        required>

                    </div>

                    <!-- STATUS -->

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                        name="status"
                        class="form-select"
                        required>

                            <option value="Hadir">
                                Hadir
                            </option>

                            <option value="Izin">
                                Izin
                            </option>

                            <option value="Sakit">
                                Sakit
                            </option>

                            <option value="Alpa">
                                Alpa
                            </option>

                        </select>

                    </div>

                </div>

                <button class="btn btn-success">

                    Absen Masuk

                </button>

            </form>

        </div>

    </div>

    <!-- ========================= -->
    <!-- ABSEN PULANG -->
    <!-- ========================= -->

    <div class="card card-form mb-4">

        <div class="card-body">

            <h5 class="fw-bold text-danger mb-4">

                Absen Pulang

            </h5>

            <form action="../proses/absen_pulang.php"
            method="POST">

                <div class="row">

                    <!-- NIK -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            NIK Karyawan
                        </label>

                        <input
                        type="number"
                        name="nik"
                        id="nik_pulang"
                        class="form-control"
                        placeholder="Masukkan NIK"
                        required>

                    </div>

                    <!-- NAMA -->

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nama Karyawan
                        </label>

                        <input
                        type="text"
                        id="nama_pulang"
                        class="form-control"
                        placeholder="Nama otomatis muncul"
                        readonly>

                    </div>

                </div>

                <button class="btn btn-danger">

                    Absen Pulang

                </button>

            </form>

        </div>

    </div>

    <!-- ========================= -->
    <!-- TABEL ABSENSI -->
    <!-- ========================= -->

    <div class="table-container">

        <div class="table-responsive">

            <table id="tabelAbsensi"
            class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>

                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Total Kerja</th>
                        <th>Shift</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $no = 1;

                    while($d = mysqli_fetch_array($data)){

                    ?>

                    <tr>

                        <!-- NO -->

                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <!-- NIK -->

                        <td>
                            <?= $d['nik'] ?>
                        </td>

                        <!-- NAMA -->

                        <td class="fw-semibold">
                            <?= $d['nama'] ?>
                        </td>

                        <!-- TANGGAL -->

                        <td class="text-center">
                            <?= $d['tanggal'] ?>
                        </td>

                        <!-- JAM MASUK -->

                        <td class="text-center jam-box text-success">

                            <?= $d['jam_masuk'] ?>

                        </td>

                        <!-- JAM PULANG -->

                        <td class="text-center jam-box text-danger">

                            <?php

                            if($d['jam_pulang'] == NULL){

                                echo "<span class='badge bg-secondary'>Belum Pulang</span>";

                            }else{

                                echo $d['jam_pulang'];

                            }

                            ?>

                        </td>

                        <!-- TOTAL KERJA -->

                        <td class="text-center">

                            <?php

                            if($d['jam_pulang'] == NULL){

                                echo "<span class='text-muted'>-</span>";

                            }else{

                                $jamMasuk = strtotime(
                                    $d['tanggal'].' '.$d['jam_masuk']
                                );

                                $jamPulang = strtotime(
                                    $d['tanggal'].' '.$d['jam_pulang']
                                );

                                // FIX SHIFT MALAM

                                if($jamPulang < $jamMasuk){

                                    $jamPulang += 86400;

                                }

                                $selisih = $jamPulang - $jamMasuk;

                                $jam = floor($selisih / 3600);

                                $menit = floor(($selisih % 3600) / 60);

                                echo "<span class='fw-bold text-primary'>";

                                echo $jam." Jam ".$menit." Menit";

                                echo "</span>";

                            }

                            ?>

                        </td>

                        <!-- SHIFT -->

                        <td class="text-center">

                            <?php

                            if($d['shift'] == 'Shift 1'){

                                echo "<span class='badge bg-primary badge-shift'>Shift 1</span>";

                            }

                            elseif($d['shift'] == 'Shift 2'){

                                echo "<span class='badge bg-warning text-dark badge-shift'>Shift 2</span>";

                            }

                            else{

                                echo "<span class='badge bg-dark badge-shift'>Shift 3</span>";

                            }

                            ?>

                        </td>

                        <!-- STATUS -->

                        <td class="text-center">

                            <?php

                            if($d['status'] == 'Hadir'){

                                echo "<span class='badge bg-success'>Hadir</span>";

                            }

                            elseif($d['status'] == 'Terlambat'){

                                echo "<span class='badge bg-warning text-dark'>Terlambat</span>";

                            }

                            elseif($d['status'] == 'Izin'){

                                echo "<span class='badge bg-info'>Izin</span>";

                            }

                            elseif($d['status'] == 'Sakit'){

                                echo "<span class='badge bg-primary'>Sakit</span>";

                            }

                            else{

                                echo "<span class='badge bg-danger'>Alpa</span>";

                            }

                            ?>

                        </td>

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

    // DATATABLE

    $('#tabelAbsensi').DataTable({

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

    // =========================
    // OTOMATIS NAMA ABSEN MASUK ADMIN GA PERLU CAPE NYARI
    // =========================

    $('#nik_masuk').keyup(function(){

        var nik = $(this).val();

        $.ajax({

            url:'../proses/cari_karyawan.php',

            type:'GET',

            data:{
                nik:nik
            },

            success:function(data){

                $('#nama_masuk').val(data);

            }

        });

    });

    // =========================
    // AUTO NAMA ABSEN PULANG
    // =========================

    $('#nik_pulang').keyup(function(){

        var nik = $(this).val();

        $.ajax({

            url:'../proses/cari_karyawan.php',

            type:'GET',

            data:{
                nik:nik
            },

            success:function(data){

                $('#nama_pulang').val(data);

            }

        });

    });

});

</script>

</body>
</html>