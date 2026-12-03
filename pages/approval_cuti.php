<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

// ==========================
// VALIDASI AKSES
// ==========================

if(
    $_SESSION['role'] != 'superadmin'
    &&
    $_SESSION['role'] != 'hrd'
    &&
    $_SESSION['role'] != 'manager'
){

    echo "
    <script>
        alert('Anda tidak memiliki akses ke halaman ini!');
        window.location='../index.php';
    </script>
    ";

    exit;

}

// ==========================
// QUERY DATA CUTI
// ==========================

$data = mysqli_query($conn,

"SELECT
cuti.*,
karyawan.nama,
karyawan.nik,
karyawan.jatah_cuti,
jabatan.nama_jabatan

FROM cuti

LEFT JOIN karyawan
ON cuti.karyawan_id = karyawan.id

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

ORDER BY cuti.id DESC"

);

if(!$data){

    die(mysqli_error($conn));

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Approval Cuti</title>

    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">

    <style>

        .catatan-box{
            min-width:220px;
        }

        .approval-info{
            font-size:12px;
            line-height:1.6;
        }

        .badge-status{
            padding:8px 12px;
            border-radius:10px;
            font-size:12px;
        }

    </style>

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <div class="topbar">

        <h4>Approval Cuti</h4>

        <a href="approval_cuti.php" class="btn btn-primary">
            Refresh
        </a>

    </div>

    <div class="table-container">

        <h5 class="mb-4">
            Daftar Approval Cuti
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>

                        <th>No</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Jenis Cuti</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Total Hari</th>
                        <th>Sisa Cuti</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th width="280">Aksi / Catatan</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    if(mysqli_num_rows($data) == 0){
                    ?>

                    <tr>
                        <td colspan="12" class="text-center text-muted">
                            Belum ada data pengajuan cuti
                        </td>
                    </tr>

                    <?php } ?>

                    <?php while($d = mysqli_fetch_array($data)){ ?>

                    <tr>

                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <td class="text-center">
                            <?= $d['nik'] ?>
                        </td>

                        <td class="fw-semibold">
                            <?= $d['nama'] ?>
                        </td>

                        <td>
                            <?= ($d['nama_jabatan'] != NULL) ? $d['nama_jabatan'] : '-' ?>
                        </td>

                        <td class="text-center">
                            <?= $d['jenis_cuti'] ?>
                        </td>

                        <td class="text-center">
                            <?= $d['tanggal_mulai'] ?>
                        </td>

                        <td class="text-center">
                            <?= $d['tanggal_selesai'] ?>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-primary badge-status">
                                <?= $d['total_hari'] ?> Hari
                            </span>
                        </td>

                        <td class="text-center">

                            <?php if($d['jatah_cuti'] < $d['total_hari'] && $d['status'] == 'Pending'){ ?>

                                <span class="fw-bold text-danger">
                                    <?= $d['jatah_cuti'] ?> Hari
                                </span>

                                <br>

                                <small class="text-danger">
                                    Cuti tidak cukup
                                </small>

                            <?php }else{ ?>

                                <span class="fw-bold text-success">
                                    <?= $d['jatah_cuti'] ?> Hari
                                </span>

                            <?php } ?>

                        </td>

                        <td>
                            <?= $d['alasan'] ?>
                        </td>

                        <td class="text-center">

                            <?php

                            if($d['status'] == 'Pending'){

                                echo "<span class='badge bg-warning text-dark badge-status'>Pending</span>";

                            }elseif($d['status'] == 'Disetujui'){

                                echo "<span class='badge bg-success badge-status'>Disetujui</span>";

                            }elseif($d['status'] == 'Ditolak'){

                                echo "<span class='badge bg-danger badge-status'>Ditolak</span>";

                            }elseif($d['status'] == 'Dibatalkan'){

                                echo "<span class='badge bg-secondary badge-status'>Dibatalkan</span>";

                            }else{

                                echo "<span class='badge bg-dark badge-status'>".$d['status']."</span>";

                            }

                            ?>

                        </td>

                        <td class="text-center catatan-box">

                            <?php if($d['status'] == 'Pending'){ ?>

                                <form
                                action="../proses/proses_approval_cuti.php"
                                method="POST">

                                    <input
                                    type="hidden"
                                    name="id"
                                    value="<?= $d['id'] ?>">

                                    <textarea
                                    name="catatan"
                                    class="form-control mb-2"
                                    placeholder="Catatan approval..."
                                    rows="2"></textarea>

                                    <button
                                    type="submit"
                                    name="aksi"
                                    value="setujui"
                                    class="btn btn-success btn-sm mb-1"
                                    onclick="return confirm('Setujui pengajuan cuti ini?')"
                                    <?= ($d['jatah_cuti'] < $d['total_hari']) ? 'disabled' : '' ?>>

                                        Setujui

                                    </button>

                                    <button
                                    type="submit"
                                    name="aksi"
                                    value="tolak"
                                    class="btn btn-danger btn-sm mb-1"
                                    onclick="return confirm('Tolak pengajuan cuti ini?')">

                                        Tolak

                                    </button>

                                    <?php if($d['jatah_cuti'] < $d['total_hari']){ ?>

                                        <div class="alert alert-danger p-2 mt-2 mb-0">
                                            Sisa cuti tidak cukup untuk disetujui.
                                        </div>

                                    <?php } ?>

                                </form>

                            <?php }else{ ?>

                                <div class="approval-info text-start">

                                    <?php if(isset($d['approved_by']) && $d['approved_by'] != NULL && $d['approved_by'] != ''){ ?>

                                        <small class="text-muted d-block">
                                            Diproses oleh:
                                        </small>

                                        <b>
                                            <?= $d['approved_by'] ?>
                                        </b>

                                    <?php }else{ ?>

                                        <span class="text-muted">
                                            Tidak ada aksi
                                        </span>

                                    <?php } ?>

                                    <?php if(isset($d['approved_at']) && $d['approved_at'] != NULL && $d['approved_at'] != ''){ ?>

                                        <br>

                                        <small class="text-muted">
                                            <?= $d['approved_at'] ?>
                                        </small>

                                    <?php } ?>

                                    <?php if(isset($d['catatan_approval']) && $d['catatan_approval'] != NULL && $d['catatan_approval'] != ''){ ?>

                                        <div class="alert alert-light border mt-2 p-2 mb-0">

                                            <small>
                                                <?= $d['catatan_approval'] ?>
                                            </small>

                                        </div>

                                    <?php } ?>

                                    <?php if($d['status'] == 'Disetujui'){ ?>

                                        <a href="../proses/batal_cuti.php?id=<?= $d['id'] ?>"
                                        class="btn btn-secondary btn-sm mt-2"
                                        onclick="return confirm('Batalkan cuti yang sudah disetujui?')">

                                            Batalkan

                                        </a>

                                    <?php } ?>

                                </div>

                            <?php } ?>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>