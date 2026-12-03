
<?php

require_once '../config/koneksi.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// =========================================
// VALIDASI LOGIN
// =========================================

if (
    !isset($_SESSION['login']) ||
    !isset($_SESSION['user_id'])
) {
    header("Location: ../login.php");
    exit;
}

// =========================================
// VALIDASI METHOD
// =========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/profil.php");
    exit;
}

// =========================================
// AMBIL DATA
// =========================================

$userId = (int) $_SESSION['user_id'];

$password = $_POST['password'] ?? '';

// =========================================
// VALIDASI PASSWORD
// =========================================

if (!is_string($password) || $password === '') {

    echo "
    <script>
        alert('Password tidak boleh kosong!');
        window.location='../pages/profil.php';
    </script>
    ";

    exit;
}

if (strlen($password) < 8) {

    echo "
    <script>
        alert('Password minimal harus 8 karakter!');
        window.location='../pages/profil.php';
    </script>
    ";

    exit;
}

// =========================================
// BUAT PASSWORD HASH
// =========================================

$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

if (!$passwordHash) {

    echo "
    <script>
        alert('Gagal memproses password!');
        window.location='../pages/profil.php';
    </script>
    ";

    exit;
}

// =========================================
// UPDATE PASSWORD
// =========================================

$stmt = mysqli_prepare(
    $conn,
    "UPDATE users SET password = ? WHERE id = ?"
);

if (!$stmt) {

    error_log(mysqli_error($conn));

    echo "
    <script>
        alert('Terjadi kesalahan saat memperbarui password!');
        window.location='../pages/profil.php';
    </script>
    ";

    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    "si",
    $passwordHash,
    $userId
);

$success = mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);

// =========================================
// HASIL UPDATE
// =========================================

if ($success) {

    echo "
    <script>
        alert('Password berhasil diperbarui!');
        window.location='../pages/profil.php';
    </script>
    ";

    exit;

} else {

    echo "
    <script>
        alert('Password gagal diperbarui!');
        window.location='../pages/profil.php';
    </script>
    ";

    exit;

}

?>
