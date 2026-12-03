<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

if($_SESSION['role'] != 'manager'){

    echo "
    <script>
        alert('Hanya Manager yang bisa akses!');
        window.location='../index.php';
    </script>
    ";

    exit;

}

// DATA PROFIL LOGIN

$user_id = $_SESSION['user_id'];

$profile = mysqli_query($conn,

"SELECT
users.username,
users.role,
karyawan.nama,
karyawan.nik,
karyawan.foto,
jabatan.nama_jabatan AS jabatan

FROM users

LEFT JOIN karyawan
ON users.karyawan_id = karyawan.id

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

WHERE users.id='$user_id'"

);

$profileData = mysqli_fetch_array($profile);

date_default_timezone_set('Asia/Jakarta');

$today = date('Y-m-d');

// TOTAL KARYAWAN

$totalKaryawan = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM karyawan")
);

// HADIR HARI INI

$hadir = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND status='Hadir'")
);

// TERLAMBAT

$terlambat = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND status='Terlambat'")
);

// CUTI PENDING

$cutiPending = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM cuti
    WHERE status='Pending'")
);

// IZIN

$izin = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND status='Izin'")
);

// SAKIT

$sakit = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND status='Sakit'")
);

// ALPA

$alpa = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND status='Alpa'")
);

// ABSENSI TERBARU

$recent = mysqli_query($conn,

"SELECT
absensi.*,
karyawan.nama,
karyawan.nik,
jabatan.nama_jabatan AS jabatan

FROM absensi

LEFT JOIN karyawan
ON absensi.karyawan_id = karyawan.id

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

ORDER BY absensi.id DESC
LIMIT 7"

);

// CUTI TERBARU

$cutiTerbaru = mysqli_query($conn,

"SELECT
cuti.*,
karyawan.nama,
karyawan.nik,
jabatan.nama_jabatan AS jabatan

FROM cuti

LEFT JOIN karyawan
ON cuti.karyawan_id = karyawan.id

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

ORDER BY cuti.id DESC
LIMIT 5"

);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Dashboard Manager</title>

    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="../assets/style.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        body{
            background:#f4f6f9;
            transition:0.3s;
        }

        .card-dashboard{
            border:none;
            border-radius:20px;
            color:white;
            overflow:hidden;
            transition:0.3s;
        }

        .card-dashboard:hover{
            transform:translateY(-5px);
        }

        .card-dashboard h2{
            font-size:35px;
            font-weight:bold;
        }

        .table-container{
            background:white;
            border-radius:20px;
            padding:25px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .chart-card{
            border:none;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .footer{
            margin-top:30px;
            text-align:center;
            color:#666;
            padding:15px;
        }

        .welcome-box{
            text-align:right;
        }

        .profile-login{
            display:flex;
            align-items:center;
            gap:12px;
        }

        .profile-login img{
            width:55px;
            height:55px;
            object-fit:cover;
            border-radius:50%;
            border:3px solid #2563eb;
            box-shadow:0 8px 20px rgba(37,99,235,0.30);
        }

        body.dark-mode{
            background:#0f172a !important;
            color:white !important;
        }

        body.dark-mode .content{
            background:#0f172a !important;
        }

        body.dark-mode .topbar,
        body.dark-mode .table-container,
        body.dark-mode .card,
        body.dark-mode .chart-card{
            background:#1e293b !important;
            color:white !important;
        }

        body.dark-mode .table{
            color:white !important;
        }

        body.dark-mode .table thead{
            background:#020617 !important;
            color:white !important;
        }

        body.dark-mode .table tbody tr{
            background:#1e293b !important;
            color:white !important;
        }

        body.dark-mode .table tbody tr:hover{
            background:#334155 !important;
        }

        body.dark-mode .table td,
        body.dark-mode .table th{
            border-color:#334155 !important;
        }

        body.dark-mode .footer{
            color:#cbd5e1 !important;
        }

        body.dark-mode .text-dark{
            color:white !important;
        }

        body.dark-mode .text-muted{
            color:#cbd5e1 !important;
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
                Dashboard Manager
            </h4>

            <small class="text-muted">
                Monitoring absensi, cuti, dan aktivitas karyawan
            </small>

        </div>

        <div class="profile-login">

            <div class="welcome-box">

                Welcome,
                <b>
                    <?= ($profileData['nama'] != NULL) ? $profileData['nama'] : $_SESSION['username'] ?>
                </b>

                <br>

                <small>
                    <?= ($profileData['jabatan'] != NULL) ? $profileData['jabatan'] : 'Manager' ?>
                </small>

                <br>

                <small id="jam"></small>

            </div>

            <?php if(isset($profileData['foto']) && $profileData['foto'] != NULL && $profileData['foto'] != ''){ ?>

                <img
                src="../assets/uploads/<?= $profileData['foto'] ?>">

            <?php }else{ ?>

                <img
                src="https://ui-avatars.com/api/?name=<?= urlencode(($profileData['nama'] != NULL) ? $profileData['nama'] : $_SESSION['username']) ?>&background=2563eb&color=fff">

            <?php } ?>

        </div>

    </div>

    <!-- CARD UTAMA -->

    <div class="row">

        <div class="col-md-3 mb-4">

            <div class="card bg-primary card-dashboard shadow">

                <div class="card-body">

                    <h5>Total Karyawan</h5>

                    <h2><?= $totalKaryawan ?></h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card bg-success card-dashboard shadow">

                <div class="card-body">

                    <h5>Hadir Hari Ini</h5>

                    <h2><?= $hadir ?></h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card bg-warning card-dashboard shadow">

                <div class="card-body">

                    <h5>Terlambat</h5>

                    <h2><?= $terlambat ?></h2>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-4">

            <div class="card bg-danger card-dashboard shadow">

                <div class="card-body">

                    <h5>Cuti Pending</h5>

                    <h2><?= $cutiPending ?></h2>

                </div>

            </div>

        </div>

    </div>

    <!-- CARD RINGKAS -->

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0">

                <div class="card-body text-center">

                    <h5>Izin Hari Ini</h5>

                    <h1 class="text-info">
                        <?= $izin ?>
                    </h1>

                    <small class="text-muted">
                        Karyawan izin hari ini
                    </small>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0">

                <div class="card-body text-center">

                    <h5>Sakit Hari Ini</h5>

                    <h1 class="text-primary">
                        <?= $sakit ?>
                    </h1>

                    <small class="text-muted">
                        Karyawan sakit hari ini
                    </small>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0">

                <div class="card-body text-center">

                    <h5>Alpa Hari Ini</h5>

                    <h1 class="text-danger">
                        <?= $alpa ?>
                    </h1>

                    <small class="text-muted">
                        Karyawan tanpa keterangan
                    </small>

                </div>

            </div>

        </div>

    </div>

    <!-- CHART -->

    <div class="card chart-card mb-4">

        <div class="card-body">

            <h5 class="mb-4">
                Grafik Absensi Hari Ini
            </h5>

            <canvas id="chartAbsensi"></canvas>

        </div>

    </div>

    <!-- ABSENSI TERBARU -->

    <div class="table-container mb-4">

        <h5 class="mb-4">
            Absensi Terbaru
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>
                        <th>No</th>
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

                    if(mysqli_num_rows($recent) == 0){

                    ?>

                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada data absensi
                        </td>
                    </tr>

                    <?php } ?>

                    <?php while($d = mysqli_fetch_array($recent)){ ?>

                    <tr>

                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <td>
                            <?= $d['nik'] ?>
                        </td>

                        <td>
                            <?= $d['nama'] ?>
                        </td>

                        <td>
                            <?= ($d['jabatan'] != NULL) ? $d['jabatan'] : '-' ?>
                        </td>

                        <td class="text-success fw-bold text-center">
                            <?= $d['jam_masuk'] ?>
                        </td>

                        <td class="text-danger fw-bold text-center">

                            <?php

                            if($d['jam_pulang'] == NULL){

                                echo "<span class='badge bg-secondary'>Belum Pulang</span>";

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

    </div>

    <!-- CUTI TERBARU -->

    <div class="table-container">

        <h5 class="mb-4">
            Pengajuan Cuti Terbaru
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>
                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                    <?php

                    $no = 1;

                    if(mysqli_num_rows($cutiTerbaru) == 0){

                    ?>

                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada pengajuan cuti
                        </td>
                    </tr>

                    <?php } ?>

                    <?php while($c = mysqli_fetch_array($cutiTerbaru)){ ?>

                    <tr>

                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <td>
                            <?= $c['nik'] ?>
                        </td>

                        <td>
                            <?= $c['nama'] ?>
                        </td>

                        <td>
                            <?= ($c['jabatan'] != NULL) ? $c['jabatan'] : '-' ?>
                        </td>

                        <td class="text-center">
                            <?= $c['tanggal_mulai'] ?>
                        </td>

                        <td class="text-center">
                            <?= $c['tanggal_selesai'] ?>
                        </td>

                        <td class="text-center">

                            <?php

                            if($c['status'] == 'Pending'){

                                echo "<span class='badge bg-warning text-dark'>Pending</span>";

                            }elseif($c['status'] == 'Disetujui'){

                                echo "<span class='badge bg-success'>Disetujui</span>";

                            }else{

                                echo "<span class='badge bg-danger'>Ditolak</span>";

                            }

                            ?>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <div class="footer">

        HRIS APP © <?= date('Y') ?>
        | Dashboard Manager

    </div>

</div>

<script>

const ctx = document.getElementById('chartAbsensi');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [
            'Hadir',
            'Terlambat',
            'Izin',
            'Sakit',
            'Alpa'
        ],

        datasets: [{

            label: 'Jumlah Absensi',

            data: [
                <?= $hadir ?>,
                <?= $terlambat ?>,
                <?= $izin ?>,
                <?= $sakit ?>,
                <?= $alpa ?>
            ],

            backgroundColor: [
                '#22c55e',
                '#facc15',
                '#0ea5e9',
                '#3b82f6',
                '#ef4444'
            ],

            borderRadius:10

        }]

    },

    options: {

        responsive:true,

        plugins: {

            legend:{
                display:false
            }

        },

        scales: {

            y: {
                beginAtZero:true
            }

        }

    }

});

</script>

<script>

function updateJam(){

    const now = new Date();

    document.getElementById('jam').innerHTML =
    now.toLocaleString();

}

setInterval(updateJam,1000);

updateJam();

</script>

<script>

const toggleBtn = document.getElementById('toggleDark');

if(toggleBtn){

    if(localStorage.getItem('darkMode') === 'enabled'){

        document.body.classList.add('dark-mode');

        toggleBtn.innerHTML =
        '<i class="fa-solid fa-sun"></i><span id="darkText">Light Mode</span>';

    }

}

</script>

</body>
</html>