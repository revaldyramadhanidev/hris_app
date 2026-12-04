
<?php

require_once __DIR__ . '/config/koneksi.php';

$message = '';
$success = false;
$isInstalled = false;

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// =========================================
// HELPER HITUNG USER
// =========================================

function getUserCount(mysqli $conn): int {

    $result = $conn->query(
        "SELECT COUNT(*) FROM users"
    );

    if (!$result) {
        throw new RuntimeException(
            "Gagal memeriksa tabel users."
        );
    }

    $count = (int)$result->fetch_row()[0];

    $result->free();

    return $count;
}

// =========================================
// PERIKSA STATUS INSTALASI
// =========================================

try {

    $isInstalled = getUserCount($conn) > 0;

} catch (Throwable $e) {

    error_log($e->getMessage());

    die(
        "Database belum siap. Periksa konfigurasi dan struktur tabel."
    );

}

// =========================================
// PROSES PEMBUATAN SUPERADMIN
// =========================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    !$isInstalled
) {

    $token = $_POST['csrf_token'] ?? '';

    // Validasi CSRF
    if (
        !is_string($token) ||
        !isset($_SESSION['setup_csrf']) ||
        !is_string($_SESSION['setup_csrf']) ||
        !hash_equals($_SESSION['setup_csrf'], $token)
    ) {

        $message = "Permintaan tidak valid. Silakan muat ulang halaman.";

    } else {

        // =========================================
        // VALIDASI TIPE INPUT
        // =========================================

        $usernameInput = $_POST['username'] ?? '';
        $emailInput = $_POST['email'] ?? '';
        $passwordInput = $_POST['password'] ?? '';
        $confirmInput = $_POST['confirm_password'] ?? '';

        if (
            !is_string($usernameInput) ||
            !is_string($emailInput) ||
            !is_string($passwordInput) ||
            !is_string($confirmInput)
        ) {

            $message = "Format input tidak valid.";

        } else {

            $username = trim($usernameInput);
            $email = strtolower(trim($emailInput));
            $password = $passwordInput;
            $confirmPassword = $confirmInput;

            // =========================================
            // VALIDASI DATA
            // =========================================

            if (
                !preg_match(
                    '/\A[a-zA-Z0-9._-]{3,50}\z/',
                    $username
                )
            ) {

                $message = "Username harus 3-50 karakter dan hanya menggunakan huruf, angka, titik, garis bawah, atau tanda hubung.";

            } elseif (
                strlen($email) > 100 ||
                !filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {

                $message = "Format email tidak valid.";

            } elseif (strlen($password) < 10) {

                $message = "Password minimal 10 karakter.";

            } elseif (strlen($password) > 72) {

                $message = "Password maksimal 72 byte.";

            } elseif ($password !== $confirmPassword) {

                $message = "Konfirmasi password tidak cocok.";

            } else {

                // =========================================
                // LOCK PROSES INSTALASI
                // Mencegah dua instalasi bersamaan
                // =========================================

                $lockName = 'hris_initial_setup';
                $lockAcquired = false;

                try {

                    $lockStmt = $conn->prepare(
                        "SELECT GET_LOCK(?, 5)"
                    );

                    if (!$lockStmt) {
                        throw new RuntimeException(
                            "Gagal membuat instalasi lock."
                        );
                    }

                    $lockStmt->bind_param(
                        "s",
                        $lockName
                    );

                    $lockStmt->execute();

                    $lockStmt->bind_result($lockResult);

                    $lockStmt->fetch();

                    $lockStmt->close();

                    $lockAcquired = ((int)$lockResult === 1);

                    if (!$lockAcquired) {

                        $message = "Proses instalasi sedang berjalan. Silakan coba kembali.";

                    } else {

                        try {

                            // Periksa ulang saat lock sudah diperoleh
                            $currentCount = getUserCount($conn);

                            if ($currentCount > 0) {

                                $isInstalled = true;

                                $message = "Akun sudah tersedia. Instalasi tidak dapat diulang.";

                            } else {

                                // =========================================
                                // HASH PASSWORD
                                // =========================================

                                $hashedPassword = password_hash(
                                    $password,
                                    PASSWORD_DEFAULT
                                );

                                if ($hashedPassword === false) {
                                    throw new RuntimeException(
                                        "Gagal membuat password hash."
                                    );
                                }

                                // =========================================
                                // INSERT SUPERADMIN
                                // =========================================

                                $stmt = $conn->prepare(
                                    "INSERT INTO users (
                                        username,
                                        email,
                                        password,
                                        role,
                                        karyawan_id,
                                        status
                                    ) VALUES (
                                        ?, ?, ?, 'superadmin', NULL, 'aktif'
                                    )"
                                );

                                if (!$stmt) {
                                    throw new RuntimeException(
                                        "Gagal menyiapkan query akun."
                                    );
                                }

                                $stmt->bind_param(
                                    "sss",
                                    $username,
                                    $email,
                                    $hashedPassword
                                );

                                $stmt->execute();

                                $stmt->close();

                                $success = true;
                                $isInstalled = true;

                                unset($_SESSION['setup_csrf']);

                                $message = "Akun Superadmin berhasil dibuat!";

                            }

                        } finally {

                            // Lepaskan lock setelah proses selesai
                            $release = $conn->prepare(
                                "SELECT RELEASE_LOCK(?)"
                            );

                            if ($release) {

                                $release->bind_param(
                                    "s",
                                    $lockName
                                );

                                $release->execute();
                                $release->close();

                            }

                        }

                    }

                } catch (Throwable $e) {

                    error_log($e->getMessage());

                    $message = "Gagal membuat akun. Periksa konfigurasi dan struktur database.";

                }

            }

        }

    }

}

// =========================================
// TOKEN CSRF
// =========================================

if (
    !$isInstalled &&
    !isset($_SESSION['setup_csrf'])
) {

    $_SESSION['setup_csrf'] = bin2hex(
        random_bytes(32)
    );

}

$csrfToken = $_SESSION['setup_csrf'] ?? '';

?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Superadmin | HRIS APP</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: #fff;
            background:
                radial-gradient(circle at top left, #2878e8, transparent 35%),
                radial-gradient(circle at bottom right, #087fc4, transparent 35%),
                #0c1428;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 7%;
        }

        .setup-wrapper {
            width: 100%;
            max-width: 1200px;
            display: grid;
            grid-template-columns: 1fr 460px;
            align-items: center;
            gap: 75px;
        }

        /* INTRO */
        .intro {
            max-width: 550px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 19px;
            border-radius: 30px;
            border: 1px solid rgba(255,255,255,.2);
            background: rgba(255,255,255,.12);
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .brand i {
            color: #60c8ff;
            font-size: 19px;
        }

        .intro h1 {
            font-size: clamp(35px, 4vw, 53px);
            line-height: 1.25;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -.8px;
        }

        .intro h1 span {
            color: #48baff;
        }

        .intro p {
            color: #cbd5e1;
            line-height: 1.8;
            font-size: 15px;
            max-width: 490px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 13px;
            margin-top: 32px;
            max-width: 440px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 17px;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 14px;
            background: rgba(255,255,255,.09);
            font-size: 13px;
            color: #e2e8f0;
        }

        .feature i {
            color: #42bfff;
            font-size: 19px;
        }

        /* CARD */
        .setup-card {
            width: 100%;
            padding: 36px;
            border-radius: 25px;
            border: 1px solid rgba(255,255,255,.2);
            background: rgba(255,255,255,.13);
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 70px rgba(0,0,0,.3);
        }

        .card-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .card-icon {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 17px;
            border-radius: 20px;
            background: linear-gradient(135deg, #1769ed, #25b7ed);
            box-shadow: 0 10px 30px rgba(30,130,255,.3);
        }

        .card-icon i {
            font-size: 32px;
        }

        .card-header h2 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .card-header p {
            color: #dbeafe;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #dbeafe;
            font-size: 17px;
        }

        .input-wrapper input {
            width: 100%;
            height: 49px;
            padding: 0 15px 0 45px;
            border: 1px solid rgba(255,255,255,.23);
            border-radius: 11px;
            outline: none;
            background: rgba(255,255,255,.12);
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            transition: .25s;
        }

        .input-wrapper input::placeholder {
            color: #cbd5e1;
        }

        .input-wrapper input:focus {
            border-color: #38bdf8;
            background: rgba(255,255,255,.18);
            box-shadow: 0 0 0 3px rgba(56,189,248,.13);
        }

        .btn-submit {
            width: 100%;
            height: 51px;
            border: none;
            border-radius: 11px;
            margin-top: 9px;
            background: linear-gradient(90deg, #1769ed, #20b5ed);
            color: #fff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .25s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 25px rgba(20,140,255,.3);
        }

        .message {
            padding: 13px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: rgba(255,255,255,.15);
            color: #fff;
            font-size: 13px;
            line-height: 1.6;
        }

        .message i {
            margin-right: 6px;
        }

        .success-state {
            text-align: center;
        }

        .success-state i {
            font-size: 48px;
            color: #4ade80;
        }

        .success-state h3 {
            margin: 15px 0 8px;
        }

        .success-state p {
            color: #dbeafe;
            font-size: 13px;
            line-height: 1.7;
        }

        .login-link {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 25px;
            border-radius: 10px;
            background: linear-gradient(90deg, #1769ed, #20b5ed);
            color: white;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .footer {
            text-align: center;
            margin-top: 26px;
            font-size: 11px;
            color: #cbd5e1;
        }

        @media (max-width: 950px) {
            body {
                padding: 35px 5%;
            }

            .setup-wrapper {
                grid-template-columns: 1fr;
                gap: 35px;
                max-width: 520px;
            }

            .intro {
                text-align: center;
                margin: auto;
            }

            .intro p {
                margin: auto;
            }

            .brand {
                margin-bottom: 20px;
            }

            .features {
                margin: 25px auto 0;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 24px 17px;
            }

            .intro h1 {
                font-size: 32px;
            }

            .intro p {
                font-size: 13px;
            }

            .features {
                gap: 8px;
            }

            .feature {
                padding: 12px 9px;
                font-size: 11px;
            }

            .setup-card {
                padding: 25px 20px;
            }

            .card-header h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="setup-wrapper">

    <section class="intro">
        <div class="brand">
            <i class="bi bi-shield-fill-check"></i>
            HRIS - Sistem Informasi SDM
        </div>

        <h1>
            Persiapkan Sistem HRIS
            <span>Lebih Cepat & Modern.</span>
        </h1>

        <p>
            Langkah pertama untuk memulai pengelolaan sumber daya manusia.
            Buat akun Superadmin untuk mendapatkan akses penuh
            dalam mengelola sistem HRIS.
        </p>

        <div class="features">
            <div class="feature">
                <i class="bi bi-shield-lock"></i>
                Secure Password
            </div>

            <div class="feature">
                <i class="bi bi-person-gear"></i>
                Admin Access
            </div>

            <div class="feature">
                <i class="bi bi-database-check"></i>
                Database Setup
            </div>

            <div class="feature">
                <i class="bi bi-check-circle"></i>
                Protected Setup
            </div>
        </div>
    </section>

    <section class="setup-card">

        <div class="card-header">
            <div class="card-icon">
                <i class="bi bi-building-lock"></i>
            </div>

            <h2>Setup Superadmin</h2>
            <p>Buat akun administrator pertama HRIS</p>
        </div>

        <?php if ($message): ?>
            <div class="message">
                <i class="bi bi-info-circle-fill"></i>
                <?= e($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>

            <div class="success-state">
                <i class="bi bi-check-circle-fill"></i>
                <h3>Akun Berhasil Dibuat!</h3>
                <p>
                    Akun Superadmin sudah siap digunakan.
                    Silakan masuk melalui halaman login.
                </p>

                <a href="login.php" class="login-link">
                    Login Sekarang <i class="bi bi-arrow-right"></i>
                </a>
            </div>

        <?php elseif ($isInstalled): ?>

            <div class="success-state">
                <i class="bi bi-shield-check"></i>
                <h3>Instalasi Sudah Selesai</h3>
                <p>
                    Sistem sudah memiliki akun pengguna.
                    Pembuatan Superadmin melalui halaman instalasi
                    telah ditutup.
                </p>

                <a href="login.php" class="login-link">
                    Kembali ke Login
                </a>
            </div>

        <?php else: ?>

            <form method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($csrfToken) ?>"
                >

                <div class="form-group">
                    <label>Username</label>
                    <div class="input-wrapper">
                        <i class="bi bi-person"></i>
                        <input
                            type="text"
                            name="username"
                            placeholder="Masukkan username"
                            required
                            maxlength="50"
                            autocomplete="username"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <div class="input-wrapper">
                        <i class="bi bi-envelope"></i>
                        <input
                            type="email"
                            name="email"
                            placeholder="Masukkan alamat email"
                            required
                            maxlength="100"
                            autocomplete="email"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <i class="bi bi-lock"></i>
                        <input
                            type="password"
                            name="password"
                            placeholder="Minimal 10 karakter"
                            required
                            minlength="10"
                            autocomplete="new-password"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <div class="input-wrapper">
                        <i class="bi bi-shield-lock"></i>
                        <input
                            type="password"
                            name="confirm_password"
                            placeholder="Ulangi password"
                            required
                            minlength="10"
                            autocomplete="new-password"
                        >
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="bi bi-person-plus-fill"></i>
                    Buat Akun Superadmin
                </button>

            </form>

        <?php endif; ?>

        <div class="footer">
            HRIS APP © 2026 | Initial Installation
        </div>

    </section>

</div>

</body>
</html>

