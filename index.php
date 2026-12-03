<?php

include 'config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:login.php");
    exit;
}

if($_SESSION['role'] == 'superadmin'){

    header("Location:pages/dashboard_superadmin.php");
    exit;

}elseif($_SESSION['role'] == 'hrd'){

    header("Location:pages/dashboard_hrd.php");
    exit;

}elseif($_SESSION['role'] == 'manager'){

    header("Location:pages/dashboard_manager.php");
    exit;

}elseif($_SESSION['role'] == 'karyawan'){

    header("Location:pages/dashboard_karyawan.php");
    exit;

}else{

    session_destroy();
    header("Location:login.php");
    exit;

}

?>