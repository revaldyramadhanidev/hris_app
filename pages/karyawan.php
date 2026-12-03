<?php

include '../config/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) {
    header("Location:../login.php");
    exit;
}

// =====================================
// HELPER AVATAR DAN HTML
// =====================================

function hrisKaryawanInitials($name) {

    $name = trim(preg_replace('/\\s+/', ' ', (string)$name));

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

function hrisKaryawanEscape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// =====================================
// AMBIL DATA KARYAWAN
// =====================================

$data = mysqli_query(
    $conn,
    "SELECT
        karyawan.*,
        jabatan.nama_jabatan,
        jabatan.gaji_pokok,
        jabatan.tunjangan
     FROM karyawan
     LEFT JOIN jabatan
        ON karyawan.jabatan_id = jabatan.id
     ORDER BY karyawan.id ASC"
);

if (!$data) {
    die('Gagal mengambil data karyawan: ' . hrisKaryawanEscape(mysqli_error($conn)));
}

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Data Karyawan</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">

    <link
        rel="stylesheet"
        href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php include '../assets/sweetalert.php'; ?>

    <style>

        .foto-karyawan {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #2563eb;
            display: block;
        }

        .avatar-inisial-karyawan {
            width: 60px;
            height: 60px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 3px solid #2563eb;
            background: #2563eb;
            color: #ffffff;
            font-size: 19px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            box-shadow: 0 5px 14px rgba(37, 99, 235, 0.22);
        }

        .foto-preview {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #2563eb;
            display: none;
            margin-top: 10px;
        }

    </style>

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <div class="topbar">

        <h4>Data Karyawan</h4>

        <a href="karyawan.php" class="btn btn-primary">
            Refresh
        </a>

    </div>

    <!-- =================================
         FORM TAMBAH KARYAWAN
    ================================== -->

    <div class="card mb-4 shadow border-0">

        <div class="card-body">

            <h5 class="mb-4">Tambah Karyawan</h5>

            <form
                action="../proses/tambah_karyawan.php"
                method="POST"
                enctype="multipart/form-data">

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">NIK</label>
                        <input
                            type="number"
                            name="nik"
                            class="form-control"
                            placeholder="Masukkan NIK"
                            required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Nama</label>
                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            placeholder="Masukkan Nama"
                            required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Jabatan</label>
                        <select name="jabatan" class="form-select" required>
                            <option value="">-- Pilih Jabatan --</option>

                            <?php
                            $jabatan = mysqli_query(
                                $conn,
                                "SELECT * FROM jabatan ORDER BY nama_jabatan ASC"
                            );

                            while ($j = mysqli_fetch_assoc($jabatan)) {
                            ?>
                                <option value="<?= hrisKaryawanEscape($j['id']) ?>">
                                    <?= hrisKaryawanEscape($j['nama_jabatan']) ?>
                                </option>
                            <?php } ?>

                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Foto Profil</label>
                        <input
                            type="file"
                            name="foto"
                            id="fotoInput"
                            class="form-control"
                            accept="image/*">

                        <img
                            id="previewFoto"
                            class="foto-preview"
                            alt="Preview foto karyawan">
                    </div>

                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Karyawan
                </button>

            </form>

        </div>

    </div>

    <!-- =================================
         TABEL DATA KARYAWAN
    ================================== -->

    <div class="table-container">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Gaji Pokok</th>
                        <th>Tunjangan</th>
                        <th>Total Gaji</th>
                        <th width="170">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    while ($d = mysqli_fetch_assoc($data)) {

                        $namaKaryawan = (string)($d['nama'] ?? '');
                        $inisial = hrisKaryawanInitials($namaKaryawan);

                        $fotoDatabase = trim((string)($d['foto'] ?? ''));
                        $fotoNama = basename(str_replace('\\', '/', $fotoDatabase));
                        $fotoPath = __DIR__ . '/../assets/uploads/' . $fotoNama;

                        // Foto hanya dianggap tersedia jika file fisiknya ada.
                        $fotoAda = (
                            $fotoNama !== '' &&
                            is_file($fotoPath)
                        );

                        $fotoUrl = '../assets/uploads/' . rawurlencode($fotoNama);

                        $gajiPokok = (float)($d['gaji_pokok'] ?? 0);
                        $tunjangan = (float)($d['tunjangan'] ?? 0);
                        $total = $gajiPokok + $tunjangan;
                    ?>

                    <tr>

                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <td class="text-center">

                            <?php if ($fotoAda) { ?>

                                <img
                                    src="<?= hrisKaryawanEscape($fotoUrl) ?>"
                                    class="foto-karyawan"
                                    alt="Foto <?= hrisKaryawanEscape($namaKaryawan) ?>"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">

                                <div
                                    class="avatar-inisial-karyawan"
                                    style="display:none;"
                                    aria-label="Inisial <?= hrisKaryawanEscape($namaKaryawan) ?>">
                                    <?= hrisKaryawanEscape($inisial) ?>
                                </div>

                            <?php } else { ?>

                                <div
                                    class="avatar-inisial-karyawan"
                                    aria-label="Inisial <?= hrisKaryawanEscape($namaKaryawan) ?>">
                                    <?= hrisKaryawanEscape($inisial) ?>
                                </div>

                            <?php } ?>

                        </td>

                        <td>
                            <?= hrisKaryawanEscape($d['nik'] ?? '') ?>
                        </td>

                        <td>
                            <?= hrisKaryawanEscape($namaKaryawan) ?>
                        </td>

                        <td>
                            <span class="badge bg-primary">
                                <?= hrisKaryawanEscape($d['nama_jabatan'] ?? '-') ?>
                            </span>
                        </td>

                        <td>
                            Rp <?= number_format($gajiPokok, 0, ',', '.') ?>
                        </td>

                        <td>
                            Rp <?= number_format($tunjangan, 0, ',', '.') ?>
                        </td>

                        <td>
                            <span class="fw-bold text-success">
                                Rp <?= number_format($total, 0, ',', '.') ?>
                            </span>
                        </td>

                        <td>

                            <a
                                href="edit_karyawan.php?id=<?= (int)$d['id'] ?>"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a
                                href="../proses/hapus_karyawan.php?id=<?= (int)$d['id'] ?>"
                                class="btn btn-danger btn-sm tombol-hapus">
                                Hapus
                            </a>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- =========================================
     JAVASCRIPT
========================================= -->

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>

$(document).ready(function () {

    $('.table').DataTable({
        responsive: true
    });

    // Konfirmasi hapus karyawan
    $('.tombol-hapus').on('click', function (e) {

        e.preventDefault();

        const href = $(this).attr('href');

        Swal.fire({
            title: 'Yakin hapus?',
            text: 'Data tidak bisa dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {
                window.location.href = href;
            }

        });

    });

});

// Preview foto karyawan baru
const fotoInput = document.getElementById('fotoInput');
const previewFoto = document.getElementById('previewFoto');

if (fotoInput && previewFoto) {

    fotoInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            previewFoto.src = '';
            previewFoto.style.display = 'none';
            return;
        }

        if (!file.type.startsWith('image/')) {

            Swal.fire({
                icon: 'error',
                title: 'File tidak valid',
                text: 'Silakan pilih file gambar.'
            });

            this.value = '';
            previewFoto.src = '';
            previewFoto.style.display = 'none';
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {
            previewFoto.src = e.target.result;
            previewFoto.style.display = 'block';
        };

        reader.readAsDataURL(file);

    });

}

</script>

</body>
</html>
