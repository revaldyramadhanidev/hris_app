<?php

require_once __DIR__ . '/../config/koneksi.php';

// =====================================
// VALIDASI SESSION LOGIN
// =====================================

if (
    !isset($_SESSION['login']) ||
    $_SESSION['login'] !== true
) {
    header("Location: ../login.php");
    exit;
}

// =====================================
// VALIDASI ROLE SUPERADMIN
// =====================================

if (
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'superadmin'
) {
    http_response_code(403);

    echo "
    <script>
        alert('Hanya Super Admin yang bisa mengakses halaman ini!');
        window.location.href='../index.php';
    </script>
    ";

    exit;
}

// =====================================
// VALIDASI USER ID
// =====================================

$user_id = filter_var(
    $_SESSION['user_id'] ?? null,
    FILTER_VALIDATE_INT
);

if ($user_id === false || $user_id === null || $user_id < 1) {

    session_unset();
    session_destroy();

    header("Location: ../login.php?error=unauthorized");
    exit;

}

// =====================================
// AMBIL DATA PROFIL DAN STATUS AKUN
// Menggunakan prepared statement
// =====================================

$profileStmt = $conn->prepare(

    "SELECT
        users.username,
        users.role,
        users.status,
        karyawan.nama,
        karyawan.nik,
        karyawan.foto,
        jabatan.nama_jabatan AS jabatan

    FROM users

    LEFT JOIN karyawan
        ON users.karyawan_id = karyawan.id

    LEFT JOIN jabatan
        ON karyawan.jabatan_id = jabatan.id

    WHERE users.id = ?
    LIMIT 1"

);

if (!$profileStmt) {

    error_log(
        "Profile query prepare error: " .
        mysqli_error($conn)
    );

    http_response_code(500);
    exit("Terjadi kesalahan saat memuat profil.");

}

$profileStmt->bind_param("i", $user_id);

if (!$profileStmt->execute()) {

    error_log(
        "Profile query execute error: " .
        $profileStmt->error
    );

    $profileStmt->close();

    http_response_code(500);
    exit("Terjadi kesalahan saat memuat profil.");

}

// Mengambil hasil tanpa ketergantungan mysqlnd

$profileStmt->bind_result(
    $dbUsername,
    $dbRole,
    $dbStatus,
    $dbNama,
    $dbNik,
    $dbFoto,
    $dbJabatan
);

$profileFound = $profileStmt->fetch();

$profileStmt->close();

// =====================================
// VALIDASI ULANG ROLE DAN STATUS DATABASE
// =====================================

if (
    $profileFound !== true ||
    $dbRole !== 'superadmin' ||
    $dbStatus !== 'aktif'
) {

    session_unset();
    session_destroy();

    header("Location: ../login.php?error=unauthorized");
    exit;

}

// Perbarui data session dari database

$_SESSION['username'] = $dbUsername;
$_SESSION['role'] = $dbRole;

// Data profil untuk dashboard

$profileData = [
    'username' => $dbUsername,
    'role'     => $dbRole,
    'nama'     => $dbNama,
    'nik'      => $dbNik,
    'foto'     => $dbFoto,
    'jabatan'  => $dbJabatan
];

// =====================================
// AVATAR INITIALS HELPER
// =====================================

function hrisDashboardInitials($name) {

    $name = trim(preg_replace('/\s+/', ' ', (string)$name));

    if ($name === '') {
        return 'U';
    }

    $parts = explode(' ', $name);

    if (count($parts) >= 2) {
        $first = function_exists('mb_substr') ? mb_substr($parts[0], 0, 1, 'UTF-8') : substr($parts[0], 0, 1);
        $second = function_exists('mb_substr') ? mb_substr($parts[1], 0, 1, 'UTF-8') : substr($parts[1], 0, 1);
        return strtoupper($first . $second);
    }

    return strtoupper(function_exists('mb_substr') ? mb_substr($parts[0], 0, 2, 'UTF-8') : substr($parts[0], 0, 2));
}

function hrisDashboardEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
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

// =====================================
// PROFIL DAN FOTO SUPERADMIN
// =====================================

$profileName = trim((string)(($profileData['nama'] ?? '') ?: ($_SESSION['username'] ?? 'Super Admin')));
$profileRole = trim((string)(($profileData['jabatan'] ?? '') ?: 'Super Admin'));
$profileInitials = hrisDashboardInitials($profileName);

$profilePhotoName = basename(str_replace('\\', '/', (string)($profileData['foto'] ?? '')));
$profilePhotoPath = __DIR__ . '/../assets/uploads/' . $profilePhotoName;
$profilePhotoExists = (
    $profilePhotoName !== '' &&
    is_file($profilePhotoPath)
);
$profilePhotoUrl = '../assets/uploads/' . rawurlencode($profilePhotoName);


date_default_timezone_set('Asia/Jakarta');

$today = date('Y-m-d');

$bulan = date('m');
$tahun = date('Y');

// TOTAL KARYAWAN

$totalKaryawan = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM karyawan")
);

// TOTAL USER

$totalUser = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM users")
);

// USER AKTIF

$userAktif = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM users WHERE status='aktif'")
);

// USER NONAKTIF

$userNonaktif = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM users WHERE status='nonaktif'")
);

// ABSENSI HARI INI

$hadir = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND status='Hadir'")
);

$terlambat = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND status='Terlambat'")
);

$izin = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND status='Izin'")
);

$sakit = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND status='Sakit'")
);

$alpa = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND status='Alpa'")
);

// CUTI PENDING

$cuti = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM cuti
    WHERE status='Pending'")
);

// STATUS CUTI

$cutiDisetujui = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM cuti
    WHERE status='Disetujui'")
);

$cutiDitolak = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM cuti
    WHERE status='Ditolak'")
);

$cutiDibatalkan = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM cuti
    WHERE status='Dibatalkan'")
);

// SHIFT HARI INI

$shift1 = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND shift='Shift 1'")
);

$shift2 = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND shift='Shift 2'")
);

$shift3 = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE tanggal='$today'
    AND shift='Shift 3'")
);

// ABSENSI BULAN INI

$hadirBulan = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
    AND status='Hadir'")
);

$terlambatBulan = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
    AND status='Terlambat'")
);

$izinBulan = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
    AND status='Izin'")
);

$sakitBulan = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
    AND status='Sakit'")
);

$alpaBulan = mysqli_num_rows(
    mysqli_query($conn,
    "SELECT * FROM absensi
    WHERE MONTH(tanggal)='$bulan'
    AND YEAR(tanggal)='$tahun'
    AND status='Alpa'")
);

// DATA ABSENSI TERBARU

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
LIMIT 5"

);

// TOP TERLAMBAT

$topTerlambat = mysqli_query($conn,

"SELECT
karyawan.nama,
karyawan.nik,
jabatan.nama_jabatan,
COUNT(absensi.id) AS total_terlambat

FROM absensi

LEFT JOIN karyawan
ON absensi.karyawan_id = karyawan.id

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

WHERE absensi.status='Terlambat'
AND MONTH(absensi.tanggal)='$bulan'
AND YEAR(absensi.tanggal)='$tahun'

GROUP BY
karyawan.id,
karyawan.nama,
karyawan.nik,
jabatan.nama_jabatan

ORDER BY total_terlambat DESC
LIMIT 5"

);

// CUTI TERBARU

$cutiTerbaru = mysqli_query($conn,

"SELECT
cuti.*,
karyawan.nama,
karyawan.nik,
jabatan.nama_jabatan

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

    <title>Dashboard Super Admin</title>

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
            height:100%;
        }

        .chart-box{
            height:320px;
        }

        .badge-shift{
            padding:7px 12px;
            border-radius:10px;
            font-size:12px;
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

        .profile-login .profile-avatar-initials{
            width:55px;
            height:55px;
            flex:0 0 55px;
            display:flex;
            align-items:center;
            justify-content:center;
            border-radius:50%;
            border:3px solid #2563eb;
            background:#2563eb;
            color:#ffffff;
            font-size:18px;
            font-weight:700;
            letter-spacing:0.5px;
            box-shadow:0 8px 20px rgba(37,99,235,0.30);
            text-transform:uppercase;
        }

        .mini-card{
            border:none;
            border-radius:20px;
            transition:0.3s;
        }

        .mini-card:hover{
            transform:translateY(-4px);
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

    <div class="topbar d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="fw-bold mb-1">
                Dashboard Super Admin
            </h4>

            <small class="text-muted">
                Monitoring utama seluruh sistem HRIS
            </small>

        </div>

        <div class="profile-login">

            <div class="welcome-box">

                Welcome,
                <b>
                    <?= hrisDashboardEscape($profileName) ?>
                </b>

                <br>

                <small>
                    <?= hrisDashboardEscape($profileRole) ?>
                </small>

                <br>

                <small id="jam"></small>

            </div>

            <?php if ($profilePhotoExists) { ?>

                <img
                    src="<?= hrisDashboardEscape($profilePhotoUrl) ?>"
                    alt="Foto profil <?= hrisDashboardEscape($profileName) ?>"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                <div
                    class="profile-avatar-initials"
                    style="display:none;"
                    aria-label="Inisial <?= hrisDashboardEscape($profileName) ?>">
                    <?= hrisDashboardEscape($profileInitials) ?>
                </div>

            <?php } else { ?>

                <div
                    class="profile-avatar-initials"
                    aria-label="Inisial <?= hrisDashboardEscape($profileName) ?>">
                    <?= hrisDashboardEscape($profileInitials) ?>
                </div>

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

                    <h2><?= $cuti ?></h2>

                </div>

            </div>

        </div>

    </div>

    <!-- CARD USER -->

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card shadow mini-card">

                <div class="card-body text-center">

                    <h5>Total User</h5>

                    <h1 class="text-primary">
                        <?= $totalUser ?>
                    </h1>

                    <small class="text-muted">
                        Semua akun sistem
                    </small>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow mini-card">

                <div class="card-body text-center">

                    <h5>User Aktif</h5>

                    <h1 class="text-success">
                        <?= $userAktif ?>
                    </h1>

                    <small class="text-muted">
                        Akun aktif
                    </small>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow mini-card">

                <div class="card-body text-center">

                    <h5>User Nonaktif</h5>

                    <h1 class="text-danger">
                        <?= $userNonaktif ?>
                    </h1>

                    <small class="text-muted">
                        Akun dinonaktifkan
                    </small>

                </div>

            </div>

        </div>

    </div>

    <!-- SHIFT CARD -->

    <div class="row">

        <div class="col-md-4 mb-4">

            <div class="card shadow mini-card">

                <div class="card-body text-center">

                    <h5>Shift 1</h5>

                    <h1 class="text-primary"><?= $shift1 ?></h1>

                    <small>Jam 07:00 - 15:00</small>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow mini-card">

                <div class="card-body text-center">

                    <h5>Shift 2</h5>

                    <h1 class="text-warning"><?= $shift2 ?></h1>

                    <small>Jam 15:00 - 23:00</small>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow mini-card">

                <div class="card-body text-center">

                    <h5>Shift 3</h5>

                    <h1 class="text-dark"><?= $shift3 ?></h1>

                    <small>Jam 23:00 - 07:00</small>

                </div>

            </div>

        </div>

    </div>

    <!-- CHART ADVANCED -->

    <div class="row">

        <div class="col-md-8 mb-4">

            <div class="card chart-card">

                <div class="card-body">

                    <h5 class="mb-4">
                        Grafik Absensi Bulan Ini
                    </h5>

                    <div class="chart-box">

                        <canvas id="chartAbsensiBulanan"></canvas>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card chart-card">

                <div class="card-body">

                    <h5 class="mb-4">
                        Status Pengajuan Cuti
                    </h5>

                    <div class="chart-box">

                        <canvas id="chartCuti"></canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- CHART HARI INI -->

    <div class="card chart-card mb-4">

        <div class="card-body">

            <h5 class="mb-4">
                Grafik Absensi Hari Ini
            </h5>

            <canvas id="chartAbsensi"></canvas>

        </div>

    </div>

    <!-- TABEL ABSENSI -->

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
                        <th>Shift</th>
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
                        <td colspan="8" class="text-center text-muted">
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

                        <td class="text-center">

                            <?php

                            if($d['shift'] == 'Shift 1'){

                                echo "<span class='badge bg-primary badge-shift'>Shift 1</span>";

                            }elseif($d['shift'] == 'Shift 2'){

                                echo "<span class='badge bg-warning text-dark badge-shift'>Shift 2</span>";

                            }else{

                                echo "<span class='badge bg-dark badge-shift'>Shift 3</span>";

                            }

                            ?>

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

    <!-- TABEL TAMBAHAN -->

    <div class="row">

        <div class="col-md-6 mb-4">

            <div class="table-container h-100">

                <h5 class="mb-4">
                    Top Karyawan Terlambat Bulan Ini
                </h5>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark text-center">

                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Total</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            $no = 1;

                            if(mysqli_num_rows($topTerlambat) == 0){
                            ?>

                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    Belum ada data terlambat bulan ini
                                </td>
                            </tr>

                            <?php } ?>

                            <?php while($t = mysqli_fetch_array($topTerlambat)){ ?>

                            <tr>

                                <td class="text-center">
                                    <?= $no++ ?>
                                </td>

                                <td>
                                    <?= $t['nama'] ?>
                                    <br>
                                    <small class="text-muted">
                                        <?= $t['nik'] ?>
                                    </small>
                                </td>

                                <td>
                                    <?= ($t['nama_jabatan'] != NULL) ? $t['nama_jabatan'] : '-' ?>
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-warning text-dark">
                                        <?= $t['total_terlambat'] ?>x
                                    </span>
                                </td>

                            </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="col-md-6 mb-4">

            <div class="table-container h-100">

                <h5 class="mb-4">
                    Pengajuan Cuti Terbaru
                </h5>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark text-center">

                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Jenis</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php
                            $no = 1;

                            if(mysqli_num_rows($cutiTerbaru) == 0){
                            ?>

                            <tr>
                                <td colspan="4" class="text-center text-muted">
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
                                    <?= $c['nama'] ?>
                                    <br>
                                    <small class="text-muted">
                                        <?= $c['nik'] ?>
                                    </small>
                                </td>

                                <td>
                                    <?= $c['jenis_cuti'] ?>
                                </td>

                                <td class="text-center">

                                    <?php

                                    if($c['status'] == 'Pending'){

                                        echo "<span class='badge bg-warning text-dark'>Pending</span>";

                                    }elseif($c['status'] == 'Disetujui'){

                                        echo "<span class='badge bg-success'>Disetujui</span>";

                                    }elseif($c['status'] == 'Ditolak'){

                                        echo "<span class='badge bg-danger'>Ditolak</span>";

                                    }else{

                                        echo "<span class='badge bg-secondary'>".$c['status']."</span>";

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

    </div>

    <div class="footer">

        HRIS APP © <?= date('Y') ?>
        | Dashboard Super Admin

    </div>

</div>

<script>

const ctxBulanan = document.getElementById('chartAbsensiBulanan');

new Chart(ctxBulanan, {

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

            label: 'Jumlah Bulan Ini',

            data: [
                <?= $hadirBulan ?>,
                <?= $terlambatBulan ?>,
                <?= $izinBulan ?>,
                <?= $sakitBulan ?>,
                <?= $alpaBulan ?>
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
        maintainAspectRatio:false,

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

const ctxCuti = document.getElementById('chartCuti');

new Chart(ctxCuti, {

    type: 'doughnut',

    data: {

        labels: [
            'Pending',
            'Disetujui',
            'Ditolak',
            'Dibatalkan'
        ],

        datasets: [{

            data: [
                <?= $cuti ?>,
                <?= $cutiDisetujui ?>,
                <?= $cutiDitolak ?>,
                <?= $cutiDibatalkan ?>
            ],

            backgroundColor: [
                '#facc15',
                '#22c55e',
                '#ef4444',
                '#64748b'
            ]

        }]

    },

    options: {

        responsive:true,
        maintainAspectRatio:false

    }

});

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