<?php

include '../config/koneksi.php';

$nik = $_GET['nik'];

$query = mysqli_query($conn,

"SELECT * FROM karyawan
WHERE nik='$nik'"

);

$data = mysqli_fetch_array($query);

if($data){

    echo $data['nama'];

}else{

    echo "";

}

?>