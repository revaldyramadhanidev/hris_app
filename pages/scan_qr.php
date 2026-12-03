<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Scan QR Absensi</title>

    <script src="https://unpkg.com/html5-qrcode"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body text-center">

            <h3 class="mb-4">

                Scan QR Absensi

            </h3>

            <div id="reader"></div>

            <div id="result" class="mt-3"></div>

        </div>

    </div>

</div>

<script>

function onScanSuccess(decodedText){

    fetch('../proses/proses_qr_absensi.php',{

        method:'POST',

        headers:{
            'Content-Type':'application/x-www-form-urlencoded'
        },

        body:
        'token=' + decodedText

    })

    .then(response => response.text())

    .then(data => {

        document.getElementById('result')
        .innerHTML = data;

    });

}

let html5QrcodeScanner =
new Html5QrcodeScanner(

    "reader",

    {
        fps:10,
        qrbox:250
    }

);

html5QrcodeScanner.render(onScanSuccess);

</script>

</body>
</html>