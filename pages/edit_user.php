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

$id = $_GET['id'];

$user = mysqli_query($conn,

"SELECT 
users.*,
karyawan.nama,
karyawan.nik

FROM users

LEFT JOIN karyawan
ON users.karyawan_id = karyawan.id

WHERE users.id='$id'"

);

$data = mysqli_fetch_array($user);

if(!$data){

    header("Location:user.php");
    exit;

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit User</title>

    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="../assets/style.css">

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <div class="topbar">

        <h4>Edit User</h4>

        <a href="user.php"
        class="btn btn-secondary">

            Kembali

        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-body">

            <form action="../proses/update_user.php"
            method="POST"
            id="formEditUser">

                <input
                type="hidden"
                name="id"
                value="<?= $data['id'] ?>">

                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label>
                            Username
                        </label>

                        <input
                        type="text"
                        class="form-control"
                        value="<?= $data['username'] ?>"
                        readonly>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>
                            Email
                        </label>

                        <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="<?= isset($data['email']) ? $data['email'] : '' ?>"
                        placeholder="contoh@gmail.com"
                        required>

                        <div
                        id="emailError"
                        class="text-danger mt-1"
                        style="display:none;font-size:13px;">

                            Email harus menggunakan format @gmail.com

                        </div>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>
                            NIK
                        </label>

                        <input
                        type="text"
                        class="form-control"
                        value="<?= ($data['nik'] != NULL) ? $data['nik'] : '-' ?>"
                        readonly>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>
                            Nama Karyawan
                        </label>

                        <input
                        type="text"
                        class="form-control"
                        value="<?= ($data['nama'] != NULL) ? $data['nama'] : 'Belum terhubung' ?>"
                        readonly>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>
                            Role
                        </label>

                        <select
                        name="role"
                        class="form-select"
                        required>

                            <option
                            value="superadmin"
                            <?= $data['role'] == 'superadmin'
                            ? 'selected'
                            : '' ?>>

                                Super Admin

                            </option>

                            <option
                            value="hrd"
                            <?= $data['role'] == 'hrd'
                            ? 'selected'
                            : '' ?>>

                                HRD

                            </option>

                            <option
                            value="manager"
                            <?= $data['role'] == 'manager'
                            ? 'selected'
                            : '' ?>>

                                Manager

                            </option>

                            <option
                            value="karyawan"
                            <?= $data['role'] == 'karyawan'
                            ? 'selected'
                            : '' ?>>

                                Karyawan

                            </option>

                        </select>

                    </div>

                    <div class="col-md-4 mb-3">

                        <label>
                            Password Baru
                        </label>

                        <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Kosongkan jika tidak diubah">

                    </div>

                </div>

                <button
                class="btn btn-success"
                id="btnSubmit">

                    Update User

                </button>

            </form>

        </div>

    </div>

</div>

<script>

const emailInput =
document.getElementById('email');

const emailError =
document.getElementById('emailError');

const formEditUser =
document.getElementById('formEditUser');

const btnSubmit =
document.getElementById('btnSubmit');

function validasiEmailGmail(){

    const email = emailInput.value.trim();

    const regex =
    /^[a-zA-Z0-9._%+-]+@gmail\.com$/;

    if(email === ''){

        emailInput.classList.remove('is-valid');
        emailInput.classList.add('is-invalid');

        emailError.style.display = 'block';

        btnSubmit.disabled = true;

        return false;

    }

    if(regex.test(email)){

        emailInput.classList.remove('is-invalid');
        emailInput.classList.add('is-valid');

        emailError.style.display = 'none';

        btnSubmit.disabled = false;

        return true;

    }else{

        emailInput.classList.remove('is-valid');
        emailInput.classList.add('is-invalid');

        emailError.style.display = 'block';

        btnSubmit.disabled = true;

        return false;

    }

}

if(emailInput){

    emailInput.addEventListener('input', function(){

        validasiEmailGmail();

    });

    validasiEmailGmail();

}

if(formEditUser){

    formEditUser.addEventListener('submit', function(e){

        if(!validasiEmailGmail()){

            e.preventDefault();

            alert('Email harus menggunakan format @gmail.com');

            return false;

        }

    });

}

</script>

</body>
</html>