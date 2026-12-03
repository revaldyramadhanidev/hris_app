
<?php

require_once __DIR__ . '/../config/koneksi.php';

// =========================================
// HELPER REDIRECT
// =========================================

function redirectLogin($error) {
    header("Location: ../login.php?error=" . urlencode($error));
    exit;
}

// =========================================
// VALIDASI METHOD
// =========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../login.php");
    exit;
}

// =========================================
// AMBIL DAN VALIDASI INPUT
// =========================================

$usernameInput = $_POST['username'] ?? '';
$passwordInput = $_POST['password'] ?? '';

if (
    !is_string($usernameInput) ||
    !is_string($passwordInput)
) {
    redirectLogin('login');
}

$username = trim($usernameInput);
$password = $passwordInput;

if ($username === '' || $password === '') {
    redirectLogin('login');
}

// =========================================
// CARI AKUN BERDASARKAN USERNAME / EMAIL
// =========================================

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        id,
        username,
        email,
        password,
        role,
        karyawan_id,
        status
     FROM users
     WHERE username = ? OR email = ?
     LIMIT 1"
);

if (!$stmt) {
    error_log("Login prepare error: " . mysqli_error($conn));
    redirectLogin('login');
}

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $username,
    $username
);

if (!mysqli_stmt_execute($stmt)) {
    error_log("Login execute error: " . mysqli_stmt_error($stmt));
    mysqli_stmt_close($stmt);
    redirectLogin('login');
}

// Ambil hasil tanpa bergantung pada mysqlnd

mysqli_stmt_bind_result(
    $stmt,
    $dbId,
    $dbUsername,
    $dbEmail,
    $dbPassword,
    $dbRole,
    $dbKaryawanId,
    $dbStatus
);

$found = mysqli_stmt_fetch($stmt);

mysqli_stmt_close($stmt);

if ($found !== true) {
    redirectLogin('username');
}

// =========================================
// VALIDASI STATUS AKUN
// =========================================

if ($dbStatus !== 'aktif') {
    redirectLogin('nonaktif');
}

// =========================================
// VALIDASI PASSWORD
// Mendukung password_hash dan MD5 lama
// =========================================

$storedPassword = (string) $dbPassword;

$passwordValid = password_verify(
    $password,
    $storedPassword
);

// Deteksi hash MD5 lama

$isLegacyMD5 = preg_match(
    '/\A[a-f0-9]{32}\z/i',
    $storedPassword
) === 1;

// Verifikasi MD5 untuk akun lama

if (
    !$passwordValid &&
    $isLegacyMD5 &&
    hash_equals(
        strtolower($storedPassword),
        md5($password)
    )
) {
    $passwordValid = true;
}

if (!$passwordValid) {
    redirectLogin('password');
}

// =========================================
// VALIDASI ROLE
// =========================================

$allowedRoles = [
    'superadmin',
    'hrd',
    'manager',
    'karyawan'
];

$role = $dbRole;

if (!in_array($role, $allowedRoles, true)) {
    redirectLogin('login');
}

// =========================================
// VALIDASI HUBUNGAN DATA KARYAWAN
// Superadmin boleh memiliki karyawan_id NULL
// Role lain wajib memiliki karyawan_id
// =========================================

if (
    $role !== 'superadmin' &&
    empty($dbKaryawanId)
) {
    redirectLogin('karyawan');
}

// =========================================
// MIGRASI PASSWORD MD5 KE PASSWORD HASH
// =========================================

$needsRehash = $isLegacyMD5 ||
    password_needs_rehash(
        $storedPassword,
        PASSWORD_DEFAULT
    );

if ($needsRehash) {

    $newHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    if ($newHash !== false) {

        $update = mysqli_prepare(
            $conn,
            "UPDATE users
             SET password = ?
             WHERE id = ?"
        );

        if ($update) {

            mysqli_stmt_bind_param(
                $update,
                "si",
                $newHash,
                $dbId
            );

            if (!mysqli_stmt_execute($update)) {
                error_log(
                    "Password migration error: " .
                    mysqli_stmt_error($update)
                );
            }

            mysqli_stmt_close($update);

        } else {
            error_log(
                "Password migration prepare error: " .
                mysqli_error($conn)
            );
        }
    }
}

// =========================================
// BUAT SESSION LOGIN
// =========================================

session_regenerate_id(true);

// Bersihkan data session sebelumnya
session_unset();

$_SESSION['login'] = true;
$_SESSION['user_id'] = $dbId;
$_SESSION['username'] = $dbUsername;
$_SESSION['role'] = $role;
$_SESSION['karyawan_id'] = $dbKaryawanId;

// =========================================
// CATAT LOG AKTIVITAS
// =========================================

$aktivitas = $dbUsername .
    " login ke sistem sebagai " .
    strtoupper($role);

$log = mysqli_prepare(
    $conn,
    "INSERT INTO log_aktivitas (
        user_id,
        aktivitas
    ) VALUES (?, ?)"
);

if ($log) {

    mysqli_stmt_bind_param(
        $log,
        "is",
        $dbId,
        $aktivitas
    );

    if (!mysqli_stmt_execute($log)) {
        error_log(
            "Activity log error: " .
            mysqli_stmt_error($log)
        );
    }

    mysqli_stmt_close($log);

} else {
    error_log(
        "Activity log prepare error: " .
        mysqli_error($conn)
    );
}

// =========================================
// REDIRECT BERDASARKAN ROLE
// =========================================

$redirects = [
    'superadmin' => '../pages/dashboard_superadmin.php',
    'hrd'        => '../pages/dashboard_hrd.php',
    'manager'    => '../pages/dashboard_manager.php',
    'karyawan'   => '../pages/dashboard_karyawan.php'
];

header("Location: " . $redirects[$role]);
exit;

?>
