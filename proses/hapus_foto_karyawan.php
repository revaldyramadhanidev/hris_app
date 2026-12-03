
<?php

include '../config/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// =====================================
// FUNGSI REDIRECT
// =====================================

function kembaliEdit($id, $status) {

    header(
        "Location: ../admin/edit_karyawan.php?id=" .
        (int)$id .
        "&foto_status=" .
        urlencode($status)
    );

    exit;
}

// =====================================
// VALIDASI LOGIN
// =====================================

if (!isset($_SESSION['login'])) {

    header("Location:../login.php");
    exit;

}

// =====================================
// VALIDASI ROLE SUPERADMIN
// =====================================

function cekSuperAdmin() {

    $roleCandidates = [];

    $roleKeys = [
        'role',
        'level',
        'akses',
        'user_role',
        'role_name'
    ];

    foreach ($roleKeys as $key) {

        if (isset($_SESSION[$key])) {
            $roleCandidates[] = $_SESSION[$key];
        }

    }

    foreach (['user', 'login'] as $sessionKey) {

        if (
            isset($_SESSION[$sessionKey]) &&
            is_array($_SESSION[$sessionKey])
        ) {

            foreach ($roleKeys as $key) {

                if (isset($_SESSION[$sessionKey][$key])) {
                    $roleCandidates[] = $_SESSION[$sessionKey][$key];
                }

            }

        }

    }

    foreach ($roleCandidates as $role) {

        $normalized = strtolower(
            preg_replace('/[^a-z]/', '', trim((string)$role))
        );

        if ($normalized === 'superadmin') {
            return true;
        }

    }

    return false;
}

// =====================================
// HANYA SUPERADMIN
// =====================================

if (!cekSuperAdmin()) {

    http_response_code(403);

    $idForbidden = filter_input(
        INPUT_POST,
        'id',
        FILTER_VALIDATE_INT
    );

    if ($idForbidden && $idForbidden > 0) {
        kembaliEdit($idForbidden, 'forbidden');
    }

    exit('Akses ditolak. Khusus Superadmin.');

}

// =====================================
// VALIDASI METHOD
// =====================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    http_response_code(405);

    exit('Method tidak diizinkan.');

}

// =====================================
// VALIDASI ID
// =====================================

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {

    header("Location: ../admin/karyawan.php");
    exit;

}

// =====================================
// VALIDASI CSRF
// =====================================

$tokenSession = $_SESSION['csrf_hapus_foto'] ?? '';

$tokenPost = $_POST['csrf_token'] ?? '';

if (
    !is_string($tokenPost) ||
    !is_string($tokenSession) ||
    $tokenSession === '' ||
    $tokenPost === '' ||
    !hash_equals($tokenSession, $tokenPost)
) {

    kembaliEdit($id, 'invalid_csrf');

}

// =====================================
// AMBIL FOTO KARYAWAN
// =====================================

$stmt = mysqli_prepare(
    $conn,
    "SELECT foto FROM karyawan WHERE id = ? LIMIT 1"
);

if (!$stmt) {
    kembaliEdit($id, 'error');
}

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$data) {

    header("Location: ../admin/karyawan.php");
    exit;

}

// =====================================
// VALIDASI FOTO
// =====================================

$fotoDatabase = trim((string)($data['foto'] ?? ''));

if ($fotoDatabase === '') {

    kembaliEdit($id, 'no_photo');

}

// Ambil nama file saja untuk mencegah path traversal

$fotoNama = basename(
    str_replace('\\', '/', $fotoDatabase)
);

if ($fotoNama === '' || $fotoNama === '.' || $fotoNama === '..') {

    kembaliEdit($id, 'error');

}

// =====================================
// HAPUS REFERENSI FOTO DARI DATABASE
// =====================================

// Mengubah foto menjadi string kosong.
// Data karyawan tidak ikut terhapus.

$stmtUpdate = mysqli_prepare(
    $conn,
    "UPDATE karyawan SET foto = '' WHERE id = ?"
);

if (!$stmtUpdate) {
    kembaliEdit($id, 'error');
}

mysqli_stmt_bind_param($stmtUpdate, "i", $id);

$updateBerhasil = mysqli_stmt_execute($stmtUpdate);

mysqli_stmt_close($stmtUpdate);

if (!$updateBerhasil) {

    kembaliEdit($id, 'error');

}

// =====================================
// CEK APAKAH FOTO DIGUNAKAN KARYAWAN LAIN
// =====================================

$stmtCek = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) AS total
     FROM karyawan
     WHERE foto = ?"
);

if ($stmtCek) {

    mysqli_stmt_bind_param($stmtCek, "s", $fotoDatabase);

    mysqli_stmt_execute($stmtCek);

    $hasilCek = mysqli_stmt_get_result($stmtCek);

    $referensi = mysqli_fetch_assoc($hasilCek);

    mysqli_stmt_close($stmtCek);

    $jumlahReferensi = (int)($referensi['total'] ?? 0);

    // =====================================
    // HAPUS FILE FISIK JIKA SUDAH TIDAK DIPAKAI
    // =====================================

    if ($jumlahReferensi === 0) {

        $uploadDir = realpath(
            __DIR__ . '/../assets/uploads'
        );

        if ($uploadDir !== false) {

            $targetFile = $uploadDir .
                DIRECTORY_SEPARATOR .
                $fotoNama;

            $realTarget = realpath($targetFile);

            // Pastikan file benar-benar berada di folder uploads

            $allowedPrefix = rtrim(
                $uploadDir,
                DIRECTORY_SEPARATOR
            ) . DIRECTORY_SEPARATOR;

            if (
                $realTarget !== false &&
                is_file($realTarget) &&
                strpos($realTarget, $allowedPrefix) === 0
            ) {

                @unlink($realTarget);

            }

        }

    }

}

// =====================================
// SELESAI
// =====================================

kembaliEdit($id, 'deleted');

?>
