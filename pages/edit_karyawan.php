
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
// CEK ROLE SUPERADMIN
// =====================================

function hrisIsSuperAdmin() {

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

    // Periksa role jika disimpan dalam array session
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

$isSuperAdmin = hrisIsSuperAdmin();

// =====================================
// CSRF TOKEN
// =====================================

if (empty($_SESSION['csrf_hapus_foto'])) {
    $_SESSION['csrf_hapus_foto'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_hapus_foto'];

// =====================================
// HELPER HTML ESCAPE
// =====================================

function h($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// =====================================
// VALIDASI ID
// =====================================

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {

    echo "
    <script>
        alert('ID karyawan tidak ditemukan!');
        window.location='karyawan.php';
    </script>
    ";

    exit;
}

// =====================================
// AMBIL DATA KARYAWAN + EMAIL USER
// =====================================

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        karyawan.*,
        users.email
     FROM karyawan
     LEFT JOIN users
        ON users.karyawan_id = karyawan.id
     WHERE karyawan.id = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$d = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$d) {

    echo "
    <script>
        alert('Data karyawan tidak ditemukan!');
        window.location='karyawan.php';
    </script>
    ";

    exit;
}

// =====================================
// FOTO KARYAWAN
// =====================================

$fotoDatabase = trim((string)($d['foto'] ?? ''));

$fotoNama = $fotoDatabase !== ''
    ? basename(str_replace('\\', '/', $fotoDatabase))
    : '';

$fotoPath = __DIR__ . '/../assets/uploads/' . $fotoNama;

$hasPhoto = (
    $fotoNama !== '' &&
    is_file($fotoPath)
);

$fotoUrl = '../assets/uploads/' . rawurlencode($fotoNama);

$avatarUrl = 'https://ui-avatars.com/api/?name=' .
    rawurlencode($d['nama']) .
    '&background=2563eb&color=fff';

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Karyawan</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="../assets/style.css"
    >

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>

        .foto-karyawan {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #2563eb;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.30);
        }

        .foto-preview {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #16a34a;
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.30);
            display: none;
            margin-top: 15px;
        }

        .btn-hapus-foto {
            margin-top: 15px;
            width: 100%;
        }

        .foto-info {
            font-size: 12px;
            line-height: 1.6;
        }

    </style>

</head>

<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <!-- TOPBAR -->

    <div class="topbar d-flex justify-content-between align-items-center mb-4">

        <h4>
            Edit Karyawan
        </h4>

        <a
            href="karyawan.php"
            class="btn btn-secondary"
        >
            Kembali
        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-body">

            <!-- =================================
                 FORM HAPUS FOTO TERPISAH
            ================================== -->

            <form
                id="hapusFotoForm"
                action="../proses/hapus_foto_karyawan.php"
                method="POST"
                class="d-none"
            >

                <input
                    type="hidden"
                    name="id"
                    value="<?= h($d['id']) ?>"
                >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= h($csrfToken) ?>"
                >

            </form>

            <!-- =================================
                 FORM UPDATE KARYAWAN
            ================================== -->

            <form
                action="../proses/update_karyawan.php"
                method="POST"
                enctype="multipart/form-data"
            >

                <input
                    type="hidden"
                    name="id"
                    value="<?= h($d['id']) ?>"
                >

                <input
                    type="hidden"
                    name="foto_lama"
                    value="<?= h($d['foto']) ?>"
                >

                <div class="row">

                    <!-- FOTO KARYAWAN -->

                    <div class="col-md-4 mb-4 text-center">

                        <label class="form-label d-block">
                            Foto Saat Ini
                        </label>

                        <img
                            src="<?= $hasPhoto ? h($fotoUrl) : h($avatarUrl) ?>"
                            class="foto-karyawan"
                            alt="Foto Karyawan"
                        >

                        <!-- GANTI FOTO -->

                        <div class="mt-3">

                            <label class="form-label">
                                Ganti Foto
                            </label>

                            <input
                                type="file"
                                name="foto"
                                id="fotoInput"
                                class="form-control"
                                accept="image/*"
                            >

                            <img
                                id="previewFoto"
                                class="foto-preview"
                                alt="Preview foto baru"
                            >

                            <small class="text-muted d-block mt-2 foto-info">

                                Kosongkan jika foto tidak ingin diganti.

                            </small>

                        </div>

                        <!-- HAPUS FOTO KHUSUS SUPERADMIN -->

                        <?php if ($isSuperAdmin && $hasPhoto) { ?>

                            <button
                                type="submit"
                                form="hapusFotoForm"
                                class="btn btn-outline-danger btn-hapus-foto"
                                id="btnHapusFoto"
                            >

                                <i class="bi bi-trash3"></i>

                                Hapus Foto Profil

                            </button>

                            <small class="text-danger d-block mt-2 foto-info">

                                Khusus Superadmin.

                            </small>

                        <?php } elseif (!$hasPhoto) { ?>

                            <div class="alert alert-light mt-3 foto-info">

                                Foto profil belum tersedia.

                            </div>

                        <?php } ?>

                    </div>

                    <!-- FORM DATA KARYAWAN -->

                    <div class="col-md-8">

                        <div class="mb-3">

                            <label class="form-label">
                                NIK
                            </label>

                            <input
                                type="number"
                                name="nik"
                                class="form-control"
                                value="<?= h($d['nik']) ?>"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Nama
                            </label>

                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                value="<?= h($d['nama']) ?>"
                                required
                            >

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Email Akun
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="<?= h($d['email'] ?? '') ?>"
                                placeholder="Masukkan email akun login"
                            >

                            <small class="text-muted">

                                Email ini digunakan untuk login selain username.

                            </small>

                        </div>

                        <!-- JABATAN -->

                        <div class="mb-3">

                            <label class="form-label">
                                Jabatan
                            </label>

                            <select
                                name="jabatan"
                                class="form-select"
                                required
                            >

                                <?php

                                $jabatan = mysqli_query(
                                    $conn,
                                    "SELECT * FROM jabatan ORDER BY nama_jabatan ASC"
                                );

                                while ($j = mysqli_fetch_assoc($jabatan)) {

                                ?>

                                    <option
                                        value="<?= h($j['id']) ?>"
                                        <?= ($d['jabatan_id'] == $j['id']) ? 'selected' : '' ?>
                                    >

                                        <?= h($j['nama_jabatan']) ?>

                                    </option>

                                <?php } ?>

                            </select>

                        </div>

                        <!-- INFORMASI -->

                        <div class="alert alert-info">

                            Gaji pokok mengikuti data jabatan.

                            Jika jabatan berubah, role user juga akan otomatis menyesuaikan.

                            Email akun akan tersimpan ke tabel users jika karyawan sudah punya akun.

                        </div>

                        <!-- UPDATE -->

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >

                            <i class="bi bi-save"></i>

                            Update Karyawan

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- =========================================
     JAVASCRIPT
========================================= -->

<script>

// =====================================
// PREVIEW FOTO BARU
// =====================================

const fotoInput = document.getElementById('fotoInput');

const previewFoto = document.getElementById('previewFoto');

if (fotoInput) {

    fotoInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            previewFoto.style.display = 'none';
            previewFoto.src = '';
            return;
        }

        if (!file.type.startsWith('image/')) {

            Swal.fire({
                icon: 'error',
                title: 'File tidak valid',
                text: 'Silakan pilih file gambar.'
            });

            this.value = '';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {

            previewFoto.src = e.target.result;

            previewFoto.style.display = 'inline-block';

        };

        reader.readAsDataURL(file);

    });

}

// =====================================
// KONFIRMASI HAPUS FOTO
// =====================================

const hapusFotoForm = document.getElementById('hapusFotoForm');

if (hapusFotoForm) {

    hapusFotoForm.addEventListener('submit', function (event) {

        event.preventDefault();

        const form = this;

        Swal.fire({

            title: 'Hapus Foto Profil?',

            text: 'Foto profil karyawan akan dihapus. Data karyawan tetap aman dan tidak akan terhapus.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#dc3545',

            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Ya, Hapus Foto',

            cancelButtonText: 'Batal'

        }).then((result) => {

            if (result.isConfirmed) {

                form.submit();

            }

        });

    });

}

// =====================================
// NOTIFIKASI HASIL PENGHAPUSAN
// =====================================

const fotoStatus = new URLSearchParams(window.location.search)
    .get('foto_status');

const statusMessages = {
    deleted: {
        icon: 'success',
        title: 'Foto Berhasil Dihapus',
        text: 'Foto profil karyawan berhasil dihapus.'
    },

    forbidden: {
        icon: 'error',
        title: 'Akses Ditolak',
        text: 'Hanya Superadmin yang dapat menghapus foto profil.'
    },

    invalid_csrf: {
        icon: 'error',
        title: 'Permintaan Tidak Valid',
        text: 'Silakan muat ulang halaman dan coba kembali.'
    },

    no_photo: {
        icon: 'info',
        title: 'Foto Tidak Ditemukan',
        text: 'Karyawan ini tidak memiliki foto profil.'
    },

    error: {
        icon: 'error',
        title: 'Gagal Menghapus Foto',
        text: 'Terjadi kesalahan saat menghapus foto profil.'
    }
};

if (fotoStatus && statusMessages[fotoStatus]) {

    const message = statusMessages[fotoStatus];

    Swal.fire({
        icon: message.icon,
        title: message.title,
        text: message.text,
        confirmButtonColor: '#2563eb'
    }).then(() => {

        const url = new URL(window.location.href);

        url.searchParams.delete('foto_status');

        window.history.replaceState({}, document.title, url);

    });

}

</script>

</body>
</html>
