<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$data = mysqli_query($conn,

"SELECT
users.*,
karyawan.nama,
karyawan.nik,
karyawan.foto,
karyawan.id AS karyawan_id,
jabatan.nama_jabatan

FROM users

LEFT JOIN karyawan
ON users.karyawan_id = karyawan.id

LEFT JOIN jabatan
ON karyawan.jabatan_id = jabatan.id

WHERE users.id='$user_id'"

);

$d = mysqli_fetch_array($data);

if(!$d){

    echo "
    <script>
        alert('Data profil tidak ditemukan!');
        window.location='profil.php';
    </script>
    ";

    exit;

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Profil</title>

    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        .foto-profil{
            width:140px;
            height:140px;
            object-fit:cover;
            border-radius:50%;
            border:5px solid #2563eb;
            box-shadow:0 10px 25px rgba(37,99,235,0.25);
        }

        .foto-preview{
            width:140px;
            height:140px;
            object-fit:cover;
            border-radius:50%;
            border:5px solid #16a34a;
            display:none;
            margin-top:15px;
        }

    </style>

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <div class="topbar mb-4">

        <h4 class="fw-bold">
            Edit Profil
        </h4>

        <a href="profil.php" class="btn btn-secondary">
            Kembali
        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-body">

            <form action="../proses/update_profil.php"
            method="POST"
            enctype="multipart/form-data">

                <input
                type="hidden"
                name="karyawan_id"
                value="<?= $d['karyawan_id'] ?>">

                <input
                type="hidden"
                name="foto_lama"
                value="<?= $d['foto'] ?>">

                <div class="row">

                    <div class="col-md-4 text-center mb-4">

                        <label class="form-label d-block">
                            Foto Saat Ini
                        </label>

                        <?php if($d['foto'] != NULL && $d['foto'] != ''){ ?>

                            <img
                            src="../assets/uploads/<?= $d['foto'] ?>"
                            class="foto-profil">

                        <?php }else{ ?>

                            <img
                            src="https://ui-avatars.com/api/?name=<?= urlencode(($d['nama'] != NULL) ? $d['nama'] : $d['username']) ?>&background=2563eb&color=fff"
                            class="foto-profil">

                        <?php } ?>

                        <div class="mt-3">

                            <label class="form-label">
                                Ganti Foto
                            </label>

                            <input
                            type="file"
                            name="foto"
                            id="fotoInput"
                            class="form-control"
                            accept="image/*">

                            <img
                            id="previewFoto"
                            class="foto-preview">

                            <small class="text-muted d-block mt-2">
                                Format JPG, JPEG, PNG, WEBP. Maksimal 2MB.
                            </small>

                        </div>

                    </div>

                    <div class="col-md-8">

                        <div class="mb-3">

                            <label>Username</label>

                            <input
                            type="text"
                            class="form-control"
                            value="<?= $d['username'] ?>"
                            readonly>

                        </div>

                        <div class="mb-3">

                            <label>Nama</label>

                            <input
                            type="text"
                            class="form-control"
                            value="<?= ($d['nama'] != NULL) ? $d['nama'] : '-' ?>"
                            readonly>

                        </div>

                        <div class="mb-3">

                            <label>NIK</label>

                            <input
                            type="text"
                            class="form-control"
                            value="<?= ($d['nik'] != NULL) ? $d['nik'] : '-' ?>"
                            readonly>

                        </div>

                        <div class="mb-3">

                            <label>Jabatan</label>

                            <input
                            type="text"
                            class="form-control"
                            value="<?= ($d['nama_jabatan'] != NULL) ? $d['nama_jabatan'] : '-' ?>"
                            readonly>

                        </div>

                        <?php if($_SESSION['role'] == 'superadmin'){ ?>

                            <div class="alert alert-success">

                                Anda memiliki akses penuh sebagai Super Admin.
                                Data karyawan, akun user, role, dan laporan dapat dikelola dari menu sistem HRIS.

                            </div>

                        <?php }elseif($_SESSION['role'] == 'hrd'){ ?>

                            <div class="alert alert-primary">

                                Anda login sebagai HRD.
                                Data karyawan dapat dikelola melalui menu Data Karyawan.
                                Di halaman ini Anda dapat mengganti foto profil sendiri.

                            </div>

                        <?php }elseif($_SESSION['role'] == 'manager'){ ?>

                            <div class="alert alert-warning">

                                Anda login sebagai Manager.
                                Untuk mengubah NIK, nama, atau jabatan, hubungi HRD.
                                Di halaman ini Anda hanya bisa mengganti foto profil sendiri.

                            </div>

                        <?php }else{ ?>

                            <div class="alert alert-info">

                                Untuk mengubah NIK, nama, atau jabatan, hubungi HRD.
                                Di halaman ini user hanya bisa mengganti foto profil sendiri.

                            </div>

                        <?php } ?>

                        <button class="btn btn-primary">

                            <i class="fa-solid fa-save"></i>
                            Simpan Profil

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

const fotoInput = document.getElementById('fotoInput');
const previewFoto = document.getElementById('previewFoto');

fotoInput.addEventListener('change', function(){

    const file = this.files[0];

    if(file){

        const reader = new FileReader();

        reader.onload = function(e){

            previewFoto.src = e.target.result;
            previewFoto.style.display = 'inline-block';

        }

        reader.readAsDataURL(file);

    }

});

</script>

</body>
</html>