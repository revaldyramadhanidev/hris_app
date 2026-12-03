<?php

include '../config/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================
// VALIDASI LOGIN
// =====================================

if (!isset($_SESSION['login'])) {
    header("Location:../login.php");
    exit;
}

// =====================================
// HELPER OUTPUT AMAN
// =====================================

function hrisEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// =====================================
// GENERATE INISIAL NAMA
// Mengambil dua kata pertama, misalnya:
// Sabila Putri Wardani -> SP
// Revaldy Ramadhani -> RR
// =====================================

function hrisGetInitials($name)
{
    $name = trim((string)$name);

    if ($name === '') {
        return 'US';
    }

    $parts = preg_split('/\s+/u', $name, -1, PREG_SPLIT_NO_EMPTY);

    if (!$parts) {
        return 'US';
    }

    if (count($parts) >= 2) {
        $first = $parts[0];
        $second = $parts[1];

        if (function_exists('mb_substr')) {
            $initials = mb_substr($first, 0, 1, 'UTF-8') .
                        mb_substr($second, 0, 1, 'UTF-8');
        } else {
            $initials = substr($first, 0, 1) . substr($second, 0, 1);
        }
    } else {
        $word = $parts[0];

        if (function_exists('mb_substr')) {
            $initials = mb_substr($word, 0, 2, 'UTF-8');
        } else {
            $initials = substr($word, 0, 2);
        }
    }

    return function_exists('mb_strtoupper')
        ? mb_strtoupper($initials, 'UTF-8')
        : strtoupper($initials);
}

// =====================================
// AMBIL DATA USER LOGIN
// =====================================

$user_id = (int)($_SESSION['user_id'] ?? 0);

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        users.*,
        karyawan.nama,
        karyawan.nik,
        karyawan.foto,
        karyawan.jatah_cuti,
        jabatan.nama_jabatan
     FROM users
     LEFT JOIN karyawan
        ON users.karyawan_id = karyawan.id
     LEFT JOIN jabatan
        ON karyawan.jabatan_id = jabatan.id
     WHERE users.id = ?
     LIMIT 1"
);

if (!$stmt) {
    http_response_code(500);
    exit('Terjadi kesalahan saat mengambil data profil.');
}

mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = $result ? mysqli_fetch_assoc($result) : null;

mysqli_stmt_close($stmt);

// =====================================
// VALIDASI DATA
// =====================================

if (!$user) {
    echo "
    <script>
        alert('Data user tidak ditemukan!');
        window.location='../login.php';
    </script>
    ";
    exit;
}

// =====================================
// NAMA DAN INISIAL PROFIL
// =====================================

$namaProfil = trim((string)($user['nama'] ?? ''));

if ($namaProfil === '') {
    $namaProfil = trim((string)($user['username'] ?? 'User'));
}

$inisialProfil = hrisGetInitials($namaProfil);

// =====================================
// CEK FOTO PROFIL
// Foto dianggap tersedia hanya jika file
// benar-benar ada di assets/uploads.
// =====================================

$fotoDatabase = trim((string)($user['foto'] ?? ''));
$fotoNamaFile = $fotoDatabase !== ''
    ? basename(str_replace('\\', '/', $fotoDatabase))
    : '';

$uploadDirectory = realpath(__DIR__ . '/../assets/uploads');
$fotoRealPath = false;
$hasProfilePhoto = false;

if ($uploadDirectory !== false && $fotoNamaFile !== '') {
    $candidatePath = $uploadDirectory . DIRECTORY_SEPARATOR . $fotoNamaFile;
    $fotoRealPath = realpath($candidatePath);

    $allowedPrefix = rtrim($uploadDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

    if (
        $fotoRealPath !== false &&
        is_file($fotoRealPath) &&
        strpos($fotoRealPath, $allowedPrefix) === 0
    ) {
        $hasProfilePhoto = true;
    }
}

$fotoUrl = $hasProfilePhoto
    ? '../assets/uploads/' . rawurlencode($fotoNamaFile)
    : '';

// =====================================
// DATA ROLE DAN CUTI
// =====================================

$roleLabel = strtoupper((string)($user['role'] ?? 'USER'));
$jabatanLabel = trim((string)($user['nama_jabatan'] ?? ''));

if ($jabatanLabel === '') {
    $jabatanLabel = $roleLabel;
}

$nik = trim((string)($user['nik'] ?? ''));
$sisaCuti = $user['jatah_cuti'] ?? 0;

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <title>Profil Saya</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="../assets/style.css">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <style>

        .profile-card {
            border: none;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .profile-header {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            padding: 40px;
            color: white;
            text-align: center;
        }

        .profile-img,
        .default-profile {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            margin: 0 auto 20px;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .profile-img {
            display: block;
            object-fit: cover;
            background: #ffffff;
        }

        .default-profile {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            color: #2563eb;
            font-size: 42px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .default-profile[hidden] {
            display: none !important;
        }

        .info-box {
            height: 100%;
            padding: 20px;
            border-radius: 15px;
            background: #f8fafc;
        }

        .info-box small {
            color: #64748b;
        }

        .info-box h6 {
            margin-top: 8px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .password-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        body.dark-mode .info-box {
            background: #334155 !important;
        }

    </style>

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <!-- TOPBAR -->

    <div class="topbar mb-4 d-flex justify-content-between align-items-center">

        <h4 class="fw-bold">
            Profil Saya
        </h4>

        <a href="edit_profil.php" class="btn btn-primary">
            <i class="fa-solid fa-pen-to-square"></i>
            Edit Profil
        </a>

    </div>

    <!-- PROFILE CARD -->

    <div class="card profile-card mb-4">

        <div class="profile-header">

            <!-- FOTO ASLI JIKA FILE TERSEDIA -->

            <?php if ($hasProfilePhoto) { ?>

                <img
                    src="<?= hrisEscape($fotoUrl) ?>"
                    class="profile-img"
                    alt="Foto profil <?= hrisEscape($namaProfil) ?>"
                    onerror="this.hidden=true; this.nextElementSibling.hidden=false;"
                >

                <!-- FALLBACK JIKA GAMBAR GAGAL DIMUAT -->

                <div class="default-profile" hidden aria-label="Inisial profil">
                    <?= hrisEscape($inisialProfil) ?>
                </div>

            <?php } else { ?>

                <!-- FOTO KOSONG / FILE HILANG: TAMPILKAN INISIAL -->

                <div class="default-profile" aria-label="Inisial profil">
                    <?= hrisEscape($inisialProfil) ?>
                </div>

            <?php } ?>

            <h3 class="fw-bold">
                <?= hrisEscape($namaProfil) ?>
            </h3>

            <p class="mb-0">
                <?= hrisEscape($jabatanLabel) ?>
            </p>

        </div>

        <!-- PROFILE INFORMATION -->

        <div class="card-body p-4">

            <div class="row">

                <!-- USERNAME -->

                <div class="col-md-6 mb-4">
                    <div class="info-box">
                        <small>Username</small>
                        <h6><?= hrisEscape($user['username'] ?? '-') ?></h6>
                    </div>
                </div>

                <!-- ROLE -->

                <div class="col-md-6 mb-4">
                    <div class="info-box">
                        <small>Role</small>
                        <h6 class="text-uppercase">
                            <?= hrisEscape($roleLabel) ?>
                        </h6>
                    </div>
                </div>

                <!-- NIK -->

                <div class="col-md-6 mb-4">
                    <div class="info-box">
                        <small>NIK</small>
                        <h6><?= $nik !== '' ? hrisEscape($nik) : '-' ?></h6>
                    </div>
                </div>

                <!-- CUTI -->

                <div class="col-md-6 mb-4">
                    <div class="info-box">
                        <small>Sisa Cuti</small>
                        <h6 class="text-success">
                            <?= hrisEscape($sisaCuti) ?> Hari
                        </h6>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- GANTI PASSWORD -->

    <div class="card password-card">

        <div class="card-body p-4">

            <h5 class="mb-4">
                <i class="fa-solid fa-key"></i>
                Ganti Password
            </h5>

            <form action="../proses/ganti_password.php" method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Password Baru
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password baru"
                            required
                        >
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            Konfirmasi Password
                        </label>

                        <input
                            type="password"
                            name="konfirmasi_password"
                            class="form-control"
                            placeholder="Ulangi password baru"
                            required
                        >
                    </div>

                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fa-solid fa-save"></i>
                    Simpan Password
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>
