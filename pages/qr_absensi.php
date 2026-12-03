<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

if(
    $_SESSION['role'] != 'superadmin'
    &&
    $_SESSION['role'] != 'hrd'
){

    echo "
    <script>
        alert('Akses ditolak!');
        window.location='../index.php';
    </script>
    ";

    exit;

}

$token =
"ABSEN-" .
date('Y-m-d');

?>

<!DOCTYPE html>
<html>
<head>

    <title>QR Absensi</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="../assets/style.css">

    <style>

        #qrcode{

            width:300px;
            height:300px;

            margin:auto;

            padding:20px;

            background:white;

            border-radius:20px;

            box-shadow:0 10px 25px rgba(0,0,0,0.15);

        }

    </style>

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <div class="card shadow border-0 text-center">

        <div class="card-body">

            <h2 class="mb-4">

                QR CODE ABSENSI

            </h2>

            <div id="qrcode"></div>

            <div class="mt-4">

                <h5>

                    Scan QR untuk absensi hari ini

                </h5>

                <p class="text-muted">

                    Token:
                    <?= $token ?>

                </p>

            </div>

        </div>

    </div>

</div>

<script>

new QRCode(
document.getElementById("qrcode"),
{
    text:
    "<?= $token ?>",

    width:300,
    height:300
});

</script>

</body>
</html>