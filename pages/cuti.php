<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

$role = $_SESSION['role'];
$karyawanLoginId = isset($_SESSION['karyawan_id']) ? $_SESSION['karyawan_id'] : '';

// ==========================
// DATA KARYAWAN LOGIN
// ==========================

$karyawanLogin = null;

if($karyawanLoginId != ''){

    $qKaryawanLogin = mysqli_query($conn,

    "SELECT * FROM karyawan
    WHERE id='$karyawanLoginId'"

    );  

    $karyawanLogin = mysqli_fetch_array($qKaryawanLogin);

}

// ==========================
// QUERY RIWAYAT CUTI
// KARYAWAN: HANYA MILIK SENDIRI
// ROLE LAIN: SEMUA DATA
// ==========================

$whereCuti = "";

if($role == 'karyawan'){

    $whereCuti =
    "WHERE cuti.karyawan_id='$karyawanLoginId'";

}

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

$whereCuti

ORDER BY cuti.id DESC"

);

if(!$data){

    die(mysqli_error($conn));

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Pengajuan Cuti</title>

    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>

        .badge-status{
            padding:8px 12px;
            border-radius:10px;
            font-size:12px;
        }

        .approval-note{
            min-width:220px;
            font-size:13px;
            line-height:1.6;
        }

    </style>

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <div class="topbar">

        <h4>
            <?php if($role == 'karyawan'){ ?>
                Ajukan Cuti
            <?php }else{ ?>
                Pengajuan Cuti
            <?php } ?>
        </h4>

        <a href="cuti.php" class="btn btn-primary">
            Refresh
        </a>

    </div>

    <div class="card shadow border-0 mb-4">

        <div class="card-body">

            <h5 class="mb-4">Form Pengajuan Cuti</h5>

            <?php if($role == 'karyawan' && !$karyawanLogin){ ?>

                <div class="alert alert-danger">
                    Akun kamu belum terhubung ke data karyawan.
                    Silakan hubungi admin.
                </div>

            <?php }else{ ?>

            <form action="../proses/tambah_cuti.php" method="POST" id="formCuti">

                <div class="row">

                    <?php if($role == 'karyawan'){ ?>

                        <input
                        type="hidden"
                        name="karyawan"
                        id="karyawanId"
                        value="<?= $karyawanLogin['id'] ?>">

                        <div class="col-md-4 mb-3">

                            <label class="form-label">NIK Karyawan</label>

                            <input
                            type="text"
                            id="inputNik"
                            class="form-control"
                            value="<?= $karyawanLogin['nik'] ?>"
                            readonly>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">Nama Karyawan</label>

                            <input
                            type="text"
                            id="namaKaryawan"
                            class="form-control"
                            value="<?= $karyawanLogin['nama'] ?>"
                            readonly>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">Sisa Jatah Cuti</label>

                            <input
                            type="text"
                            id="jatahCuti"
                            class="form-control"
                            value="<?= $karyawanLogin['jatah_cuti'] ?> Hari"
                            readonly>

                        </div>

                    <?php }else{ ?>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">NIK Karyawan</label>

                            <input
                            type="text"
                            id="inputNik"
                            class="form-control"
                            placeholder="Masukkan NIK Karyawan"
                            autocomplete="off"
                            required>

                            <input
                            type="hidden"
                            name="karyawan"
                            id="karyawanId">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">Nama Karyawan</label>

                            <input
                            type="text"
                            id="namaKaryawan"
                            class="form-control"
                            placeholder="Nama otomatis muncul"
                            readonly>

                        </div>

                        <div class="col-md-4 mb-3">

                            <label class="form-label">Sisa Jatah Cuti</label>

                            <input
                            type="text"
                            id="jatahCuti"
                            class="form-control"
                            placeholder="Sisa cuti otomatis muncul"
                            readonly>

                        </div>

                    <?php } ?>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Jenis Cuti</label>

                        <select name="jenis_cuti" id="jenisCuti" class="form-select" required>

                            <option value="Cuti Tahunan">Cuti Tahunan</option>
                            <option value="Cuti Hamil">Cuti Hamil</option>
                            <option value="Izin">Izin</option>

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Status</label>

                        <input
                        type="text"
                        class="form-control"
                        value="Pending"
                        readonly>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Tanggal Mulai</label>

                        <input
                        type="date"
                        name="tanggal_mulai"
                        id="tanggalMulai"
                        class="form-control"
                        required>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label class="form-label">Tanggal Selesai</label>

                        <input
                        type="date"
                        name="tanggal_selesai"
                        id="tanggalSelesai"
                        class="form-control"
                        required>

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">Alasan Cuti</label>

                    <textarea
                    name="alasan"
                    class="form-control"
                    rows="4"
                    required></textarea>

                </div>

                <button type="submit" class="btn btn-success">
                    Ajukan Cuti
                </button>

            </form>

            <?php } ?>

        </div>

    </div>

    <div class="table-container">

        <h5 class="mb-4">
            <?php if($role == 'karyawan'){ ?>
                Riwayat Pengajuan Cuti Saya
            <?php }else{ ?>
                Riwayat Pengajuan Cuti Semua Karyawan
            <?php } ?>
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>
                        <th>No</th>

                        <?php if($role != 'karyawan'){ ?>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                        <?php } ?>

                        <th>Jenis Cuti</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Total Hari</th>
                        <th>Sisa Cuti</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th>Approval</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    if(mysqli_num_rows($data) == 0){
                    ?>

                    <tr>
                        <td colspan="<?= ($role == 'karyawan') ? '9' : '12' ?>"
                        class="text-center text-muted">
                            Belum ada riwayat pengajuan cuti
                        </td>
                    </tr>

                    <?php } ?>

                    <?php while($d = mysqli_fetch_array($data)){ ?>

                    <tr>

                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <?php if($role != 'karyawan'){ ?>

                            <td class="text-center"><?= $d['nik'] ?></td>

                            <td class="fw-semibold"><?= $d['nama'] ?></td>

                            <td>
                                <?= ($d['nama_jabatan'] != NULL) ? $d['nama_jabatan'] : '-' ?>
                            </td>

                        <?php } ?>

                        <td class="text-center"><?= $d['jenis_cuti'] ?></td>

                        <td class="text-center"><?= $d['tanggal_mulai'] ?></td>

                        <td class="text-center"><?= $d['tanggal_selesai'] ?></td>

                        <td class="text-center">
                            <span class="badge bg-primary badge-status">
                                <?= $d['total_hari'] ?> Hari
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="fw-bold text-success">
                                <?= $d['jatah_cuti'] ?> Hari
                            </span>
                        </td>

                        <td><?= $d['alasan'] ?></td>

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

                        <td class="approval-note">

                            <?php if($d['status'] == 'Pending'){ ?>

                                <span class="text-muted">
                                    Belum diproses
                                </span>

                            <?php }else{ ?>

                                <?php if(isset($d['approved_by']) && $d['approved_by'] != NULL && $d['approved_by'] != ''){ ?>

                                    <small class="text-muted d-block">
                                        Diproses oleh:
                                    </small>

                                    <b>
                                        <?= $d['approved_by'] ?>
                                    </b>

                                <?php }else{ ?>

                                    <span class="text-muted">
                                        Tidak ada data approval
                                    </span>

                                <?php } ?>

                                <?php if(isset($d['approved_at']) && $d['approved_at'] != NULL && $d['approved_at'] != ''){ ?>

                                    <br>

                                    <small class="text-muted">
                                        <?= $d['approved_at'] ?>
                                    </small>

                                <?php } ?>

                                <?php if(isset($d['catatan_approval']) && $d['catatan_approval'] != NULL && $d['catatan_approval'] != ''){ ?>

                                    <div class="note-approval">

                                        <small>
                                            <?= $d['catatan_approval'] ?>
                                        </small>

                                    </div>

                                <?php } ?>

                            <?php } ?>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

const roleLogin = '<?= $role ?>';

const dataKaryawan = [

<?php

$karyawanScript = mysqli_query($conn,
"SELECT * FROM karyawan ORDER BY nik ASC");

while($k = mysqli_fetch_array($karyawanScript)){

?>

{
    id:'<?= $k['id'] ?>',
    nik:'<?= $k['nik'] ?>',
    nama:'<?= addslashes($k['nama']) ?>',
    jatah:'<?= $k['jatah_cuti'] ?>'
},

<?php } ?>

];

const inputNik = document.getElementById('inputNik');
const namaKaryawan = document.getElementById('namaKaryawan');
const jatahCuti = document.getElementById('jatahCuti');
const karyawanId = document.getElementById('karyawanId');
const formCuti = document.getElementById('formCuti');
const tanggalMulai = document.getElementById('tanggalMulai');
const tanggalSelesai = document.getElementById('tanggalSelesai');

if(roleLogin !== 'karyawan' && inputNik){

    inputNik.addEventListener('keyup', function(){

        const nik = this.value.trim();

        const found = dataKaryawan.find(function(karyawan){
            return karyawan.nik === nik;
        });

        if(found){

            namaKaryawan.value = found.nama;
            jatahCuti.value = found.jatah + ' Hari';
            karyawanId.value = found.id;

        }else{

            namaKaryawan.value = '';
            jatahCuti.value = '';
            karyawanId.value = '';

        }

    });

}

if(formCuti){

    formCuti.addEventListener('submit', function(e){

        e.preventDefault();

        if(karyawanId.value === ''){

            Swal.fire({
                icon:'error',
                title:'Data karyawan tidak ditemukan!',
                text:'Silakan pastikan akun sudah terhubung dengan data karyawan.',
                confirmButtonColor:'#dc2626'
            });

            return;

        }

        if(tanggalSelesai.value < tanggalMulai.value){

            Swal.fire({
                icon:'error',
                title:'Tanggal tidak valid!',
                text:'Tanggal selesai tidak boleh lebih kecil dari tanggal mulai.',
                confirmButtonColor:'#dc2626'
            });

            return;

        }

        Swal.fire({
            title:'Ajukan cuti?',
            text:'Pastikan data pengajuan cuti sudah benar.',
            icon:'question',
            showCancelButton:true,
            confirmButtonText:'Ya, ajukan',
            cancelButtonText:'Batal',
            confirmButtonColor:'#16a34a',
            cancelButtonColor:'#dc2626'
        }).then((result) => {

            if(result.isConfirmed){

                formCuti.submit();

            }

        });

    });

}

</script>

</body>
</html>