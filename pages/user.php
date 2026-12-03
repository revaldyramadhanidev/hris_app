<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

if($_SESSION['role'] != 'superadmin'){

    echo "
    <script>
        alert('Hanya Super Admin yang bisa akses!');
        window.location='../index.php';
    </script>
    ";

    exit;

}

$jumlahKaryawan = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM karyawan")
);

// ==========================
// QUERY DATA SUPER ADMIN
// ==========================

$superadmin = mysqli_query($conn,

"SELECT 
users.*,
karyawan.nama,
karyawan.nik,
jabatan.nama_jabatan AS jabatan

FROM users

LEFT JOIN karyawan
ON users.karyawan_id = karyawan.id

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

WHERE users.role='superadmin'

ORDER BY users.id DESC"

);

// ==========================
// QUERY DATA HRD
// ==========================

$hrd = mysqli_query($conn,

"SELECT 
users.*,
karyawan.nama,
karyawan.nik,
jabatan.nama_jabatan AS jabatan

FROM users

LEFT JOIN karyawan
ON users.karyawan_id = karyawan.id

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

WHERE users.role='hrd'

ORDER BY users.id DESC"

);

// ==========================
// QUERY DATA MANAGER
// ==========================

$manager = mysqli_query($conn,

"SELECT 
users.*,
karyawan.nama,
karyawan.nik,
jabatan.nama_jabatan AS jabatan

FROM users

LEFT JOIN karyawan
ON users.karyawan_id = karyawan.id

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

WHERE users.role='manager'

ORDER BY users.id DESC"

);

// ==========================
// QUERY DATA KARYAWAN
// ==========================

$karyawanUser = mysqli_query($conn,

"SELECT 
users.*,
karyawan.nama,
karyawan.nik,
jabatan.nama_jabatan AS jabatan

FROM users

LEFT JOIN karyawan
ON users.karyawan_id = karyawan.id

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

WHERE users.role='karyawan'

ORDER BY users.id DESC"

);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Manajemen User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <div class="topbar">

        <h4>Manajemen User</h4>

        <a href="user.php" class="btn btn-primary">
            Refresh
        </a>

    </div>

    <?php if($jumlahKaryawan == 0){ ?>

        <div class="alert alert-warning shadow-sm">

            Data karyawan belum tersedia. Silakan tambah data karyawan terlebih dahulu sebelum membuat akun user.

        </div>

        <a href="karyawan.php" class="btn btn-primary mb-4">
            Tambah Data Karyawan
        </a>

    <?php }else{ ?>

    <!-- FORM TAMBAH USER -->

    <div class="card shadow border-0 mb-4">

        <div class="card-body">

            <h5 class="mb-4">
                Tambah User
            </h5>

            <form action="../proses/tambah_user.php" method="POST" id="formUser">

                <div class="row">

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Username
                        </label>

                        <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        required>

                    </div>

                    <div class="col-md-3 mb-3"> 

                        <label>
                            Email
                        </label> 

                    <input
                    type="email"
                    name="email"
                    id="emailUser"
                    class="form-control"
                    placeholder="contoh@gmail.com"
                    required>

                    <div
                    id="emailUserError"
                    class="text-danger mt-1"
                    style="display:none;font-size:13px;">

                        Email harus menggunakan format @gmail.com

                    </div>
                </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            NIK Karyawan
                        </label>

                        <input
                        type="text"
                        id="inputNik"
                        class="form-control"
                        placeholder="Masukkan NIK"
                        autocomplete="off"
                        required>

                        <input
                        type="hidden"
                        name="karyawan_id"
                        id="karyawanId">

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Nama Karyawan
                        </label>

                        <input
                        type="text"
                        id="namaKaryawan"
                        class="form-control"
                        placeholder="Nama otomatis muncul"
                        readonly>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Jabatan
                        </label>

                        <input
                        type="text"
                        id="jabatanKaryawan"
                        class="form-control"
                        placeholder="Jabatan otomatis muncul"
                        readonly>

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Role Otomatis
                        </label>

                        <input
                        type="text"
                        id="roleView"
                        class="form-control"
                        placeholder="Role otomatis muncul"
                        readonly>

                        <input
                        type="hidden"
                        name="role"
                        id="roleSelect">

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required>

                    </div>

                </div>

                <button class="btn btn-success">
                    Simpan User
                </button>

            </form>

        </div>

    </div>

    <?php } ?>

    <!-- ==========================
         DATA SUPER ADMIN
    =========================== -->

    <div class="table-container mb-4">

        <h5 class="mb-4">
            Data Super Admin
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php

                    $no = 1;

                    if(mysqli_num_rows($superadmin) == 0){

                    ?>

                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            Belum ada data Super Admin
                        </td>
                    </tr>

                    <?php } ?>

                    <?php while($d = mysqli_fetch_array($superadmin)){ ?>

                    <tr>

                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <td class="fw-semibold">
                            <?= $d['username'] ?>
                        </td>

                        <td>
                            <?= ($d['email'] != NULL && $d['email'] != '') ? $d['email'] : '-' ?>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-danger">
                                Super Admin
                            </span>
                        </td>

                        <td class="text-center">
                            <?= ($d['nik'] != NULL) ? $d['nik'] : '-' ?>
                        </td>

                        <td>
                            <?= ($d['nama'] != NULL) ? $d['nama'] : 'Belum terhubung' ?>
                        </td>

                        <td>
                            <?= ($d['jabatan'] != NULL) ? $d['jabatan'] : '-' ?>
                        </td>

                        <td class="text-center">

                            <?php if($d['status'] == 'aktif'){ ?>

                                <span class="badge bg-success">
                                    Aktif
                                </span>

                            <?php }else{ ?>

                                <span class="badge bg-danger">
                                    Nonaktif
                                </span>

                            <?php } ?>

                        </td>

                        <td class="text-center">

                            <a href="edit_user.php?id=<?= $d['id'] ?>"
                            class="btn btn-warning btn-sm mb-1">
                                Edit
                            </a>

                            <?php if($d['username'] != $_SESSION['username']){ ?>

                                <?php if($d['status'] == 'aktif'){ ?>

                                    <a href="../proses/toggle_status_user.php?id=<?= $d['id'] ?>&status=nonaktif"
                                    class="btn btn-secondary btn-sm mb-1"
                                    onclick="return confirm('Nonaktifkan akun ini?')">
                                        Nonaktifkan
                                    </a>

                                <?php }else{ ?>

                                    <a href="../proses/toggle_status_user.php?id=<?= $d['id'] ?>&status=aktif"
                                    class="btn btn-success btn-sm mb-1"
                                    onclick="return confirm('Aktifkan akun ini?')">
                                        Aktifkan
                                    </a>

                                <?php } ?>

                                <a href="../proses/hapus_user.php?id=<?= $d['id'] ?>"
                                class="btn btn-danger btn-sm mb-1"
                                onclick="return confirm('Yakin ingin menghapus user ini?')">
                                    Hapus
                                </a>

                            <?php }else{ ?>

                                <span class="badge bg-secondary">
                                    Akun Aktif
                                </span>

                            <?php } ?>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- ==========================
         DATA HRD
    =========================== -->

    <div class="table-container mb-4">

        <h5 class="mb-4">
            Data HRD
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php

                    $no = 1;

                    if(mysqli_num_rows($hrd) == 0){

                    ?>

                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            Belum ada data HRD
                        </td>
                    </tr>

                    <?php } ?>

                    <?php while($d = mysqli_fetch_array($hrd)){ ?>

                    <tr>

                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <td class="fw-semibold">
                            <?= $d['username'] ?>
                        </td>

                        <td>
                            <?= ($d['email'] != NULL && $d['email'] != '') ? $d['email'] : '-' ?>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-primary">
                                HRD
                            </span>
                        </td>

                        <td class="text-center">
                            <?= ($d['nik'] != NULL) ? $d['nik'] : '-' ?>
                        </td>

                        <td>
                            <?= ($d['nama'] != NULL) ? $d['nama'] : 'Belum terhubung' ?>
                        </td>

                        <td>
                            <?= ($d['jabatan'] != NULL) ? $d['jabatan'] : '-' ?>
                        </td>

                        <td class="text-center">

                            <?php if($d['status'] == 'aktif'){ ?>

                                <span class="badge bg-success">
                                    Aktif
                                </span>

                            <?php }else{ ?>

                                <span class="badge bg-danger">
                                    Nonaktif
                                </span>

                            <?php } ?>

                        </td>

                        <td class="text-center">

                            <a href="edit_user.php?id=<?= $d['id'] ?>"
                            class="btn btn-warning btn-sm mb-1">
                                Edit
                            </a>

                            <?php if($d['username'] != $_SESSION['username']){ ?>

                                <?php if($d['status'] == 'aktif'){ ?>

                                    <a href="../proses/toggle_status_user.php?id=<?= $d['id'] ?>&status=nonaktif"
                                    class="btn btn-secondary btn-sm mb-1"
                                    onclick="return confirm('Nonaktifkan akun ini?')">
                                        Nonaktifkan
                                    </a>

                                <?php }else{ ?>

                                    <a href="../proses/toggle_status_user.php?id=<?= $d['id'] ?>&status=aktif"
                                    class="btn btn-success btn-sm mb-1"
                                    onclick="return confirm('Aktifkan akun ini?')">
                                        Aktifkan
                                    </a>

                                <?php } ?>

                                <a href="../proses/hapus_user.php?id=<?= $d['id'] ?>"
                                class="btn btn-danger btn-sm mb-1"
                                onclick="return confirm('Yakin ingin menghapus user ini?')">
                                    Hapus
                                </a>

                            <?php }else{ ?>

                                <span class="badge bg-secondary">
                                    Akun Aktif
                                </span>

                            <?php } ?>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- ==========================
         DATA MANAGER
    =========================== -->

    <div class="table-container mb-4">

        <h5 class="mb-4">
            Data Manager
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php

                    $no = 1;

                    if(mysqli_num_rows($manager) == 0){

                    ?>

                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            Belum ada data Manager
                        </td>
                    </tr>

                    <?php } ?>

                    <?php while($d = mysqli_fetch_array($manager)){ ?>

                    <tr>

                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <td class="fw-semibold">
                            <?= $d['username'] ?>
                        </td>

                        <td>
                            <?= ($d['email'] != NULL && $d['email'] != '') ? $d['email'] : '-' ?>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-warning text-dark">
                                Manager
                            </span>
                        </td>

                        <td class="text-center">
                            <?= ($d['nik'] != NULL) ? $d['nik'] : '-' ?>
                        </td>

                        <td>
                            <?= ($d['nama'] != NULL) ? $d['nama'] : 'Belum terhubung' ?>
                        </td>

                        <td>
                            <?= ($d['jabatan'] != NULL) ? $d['jabatan'] : '-' ?>
                        </td>

                        <td class="text-center">

                            <?php if($d['status'] == 'aktif'){ ?>

                                <span class="badge bg-success">
                                    Aktif
                                </span>

                            <?php }else{ ?>

                                <span class="badge bg-danger">
                                    Nonaktif
                                </span>

                            <?php } ?>

                        </td>

                        <td class="text-center">

                            <a href="edit_user.php?id=<?= $d['id'] ?>"
                            class="btn btn-warning btn-sm mb-1">
                                Edit
                            </a>

                            <?php if($d['username'] != $_SESSION['username']){ ?>

                                <?php if($d['status'] == 'aktif'){ ?>

                                    <a href="../proses/toggle_status_user.php?id=<?= $d['id'] ?>&status=nonaktif"
                                    class="btn btn-secondary btn-sm mb-1"
                                    onclick="return confirm('Nonaktifkan akun ini?')">
                                        Nonaktifkan
                                    </a>

                                <?php }else{ ?>

                                    <a href="../proses/toggle_status_user.php?id=<?= $d['id'] ?>&status=aktif"
                                    class="btn btn-success btn-sm mb-1"
                                    onclick="return confirm('Aktifkan akun ini?')">
                                        Aktifkan
                                    </a>

                                <?php } ?>

                                <a href="../proses/hapus_user.php?id=<?= $d['id'] ?>"
                                class="btn btn-danger btn-sm mb-1"
                                onclick="return confirm('Yakin ingin menghapus user ini?')">
                                    Hapus
                                </a>

                            <?php }else{ ?>

                                <span class="badge bg-secondary">
                                    Akun Aktif
                                </span>

                            <?php } ?>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <!-- ==========================
         DATA KARYAWAN
    =========================== -->

    <div class="table-container">

        <h5 class="mb-4">
            Data Karyawan
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php

                    $no = 1;

                    if(mysqli_num_rows($karyawanUser) == 0){

                    ?>

                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            Belum ada data karyawan
                        </td>
                    </tr>

                    <?php } ?>

                    <?php while($d = mysqli_fetch_array($karyawanUser)){ ?>

                    <tr>

                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <td class="fw-semibold">
                            <?= $d['username'] ?>
                        </td>

                        <td>
                            <?= ($d['email'] != NULL && $d['email'] != '') ? $d['email'] : '-' ?>
                        </td>

                        <td class="text-center">
                            <span class="badge bg-success">
                                Karyawan
                            </span>
                        </td>

                        <td class="text-center">
                            <?= ($d['nik'] != NULL) ? $d['nik'] : '-' ?>
                        </td>

                        <td>
                            <?= ($d['nama'] != NULL) ? $d['nama'] : 'Belum terhubung' ?>
                        </td>

                        <td>
                            <?= ($d['jabatan'] != NULL) ? $d['jabatan'] : '-' ?>
                        </td>

                        <td class="text-center">

                            <?php if($d['status'] == 'aktif'){ ?>

                                <span class="badge bg-success">
                                    Aktif
                                </span>

                            <?php }else{ ?>

                                <span class="badge bg-danger">
                                    Nonaktif
                                </span>

                            <?php } ?>

                        </td>

                        <td class="text-center">

                            <a href="edit_user.php?id=<?= $d['id'] ?>"
                            class="btn btn-warning btn-sm mb-1">
                                Edit
                            </a>

                            <?php if($d['username'] != $_SESSION['username']){ ?>

                                <?php if($d['status'] == 'aktif'){ ?>

                                    <a href="../proses/toggle_status_user.php?id=<?= $d['id'] ?>&status=nonaktif"
                                    class="btn btn-secondary btn-sm mb-1"
                                    onclick="return confirm('Nonaktifkan akun ini?')">
                                        Nonaktifkan
                                    </a>

                                <?php }else{ ?>

                                    <a href="../proses/toggle_status_user.php?id=<?= $d['id'] ?>&status=aktif"
                                    class="btn btn-success btn-sm mb-1"
                                    onclick="return confirm('Aktifkan akun ini?')">
                                        Aktifkan
                                    </a>

                                <?php } ?>

                                <a href="../proses/hapus_user.php?id=<?= $d['id'] ?>"
                                class="btn btn-danger btn-sm mb-1"
                                onclick="return confirm('Yakin ingin menghapus user ini?')">
                                    Hapus
                                </a>

                            <?php }else{ ?>

                                <span class="badge bg-secondary">
                                    Akun Aktif
                                </span>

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

const dataKaryawan = [

<?php

$karyawanScript = mysqli_query($conn,

"SELECT
karyawan.*,
jabatan.nama_jabatan AS jabatan

FROM karyawan

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

ORDER BY karyawan.nik ASC"

);

while($k = mysqli_fetch_array($karyawanScript)){

?>

{
    id:'<?= $k['id'] ?>',
    nik:'<?= $k['nik'] ?>',
    nama:'<?= addslashes($k['nama']) ?>',
    jabatan:'<?= strtolower(addslashes($k['jabatan'])) ?>'
},

<?php } ?>

];

const inputNik = document.getElementById('inputNik');
const namaKaryawan = document.getElementById('namaKaryawan');
const jabatanKaryawan = document.getElementById('jabatanKaryawan');
const karyawanId = document.getElementById('karyawanId');
const roleSelect = document.getElementById('roleSelect');
const roleView = document.getElementById('roleView');
const formUser = document.getElementById('formUser');

if(inputNik){

    inputNik.addEventListener('keyup', function(){

        const nik = this.value.trim();

        const found = dataKaryawan.find(function(karyawan){

            return karyawan.nik === nik;

        });

        if(found){

            namaKaryawan.value = found.nama;
            jabatanKaryawan.value = found.jabatan;
            karyawanId.value = found.id;

            let role = 'karyawan';
            let roleLabel = 'Karyawan';

            if(
                found.jabatan.includes('direktur')
                ||
                found.jabatan.includes('general manager')
                ||
                found.jabatan.includes('manager it')
            ){

                role = 'superadmin';
                roleLabel = 'Super Admin';

            }else if(
                found.jabatan.includes('manager hr')
                ||
                found.jabatan.includes('staff hr')
            ){

                role = 'hrd';
                roleLabel = 'HRD';

            }else if(
                found.jabatan.includes('supervisor')
            ){

                role = 'manager';
                roleLabel = 'Manager';

            }

            roleSelect.value = role;
            roleView.value = roleLabel;

        }else{

            namaKaryawan.value = '';
            jabatanKaryawan.value = '';
            karyawanId.value = '';
            roleSelect.value = '';
            roleView.value = '';

        }

    });

}


const emailUser =
document.getElementById('emailUser');

const emailUserError =
document.getElementById('emailUserError');

function validasiEmailUser(){

    if(!emailUser){

        return true;

    }

    const email =
    emailUser.value.trim();

    const regex =
    /^[a-zA-Z0-9._%+-]+@gmail\.com$/;

    if(email === ''){

        emailUser.classList.remove('is-valid');
        emailUser.classList.add('is-invalid');

        if(emailUserError){

            emailUserError.style.display = 'block';

        }

        return false;

    }

    if(regex.test(email)){

        emailUser.classList.remove('is-invalid');
        emailUser.classList.add('is-valid');

        if(emailUserError){

            emailUserError.style.display = 'none';

        }

        return true;

    }else{

        emailUser.classList.remove('is-valid');
        emailUser.classList.add('is-invalid');

        if(emailUserError){

            emailUserError.style.display = 'block';

        }

        return false;

    }

}

if(emailUser){

    emailUser.addEventListener('input', function(){

        validasiEmailUser();

    });

}

if(formUser){

    formUser.addEventListener('submit', function(e){

        if(!validasiEmailUser()){

            e.preventDefault();

            alert('Email harus menggunakan format @gmail.com');

            return false;

        }

        if(karyawanId.value === ''){

            e.preventDefault();

            alert('NIK karyawan tidak ditemukan!');

            return false;

        }

        if(roleSelect.value === ''){

            e.preventDefault();

            alert('Role belum terdeteksi!');

            return false;

        }

    });

}

</script>

</body>
</html>