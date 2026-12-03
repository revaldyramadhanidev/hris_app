<?php

$current_page = basename($_SERVER['PHP_SELF']);

$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

// =====================================
// AUTO BASE URL
// =====================================

$base_url = '';

if(strpos($_SERVER['PHP_SELF'], '/pages/') !== false){

    $base_url = '../';

}

// =====================================
// BADGE APPROVAL CUTI
// =====================================

$pendingCuti = 0;

if($role == 'superadmin' || $role == 'hrd' || $role == 'manager'){

    $qPendingCuti = mysqli_query($conn,

    "SELECT * FROM cuti
    WHERE status='Pending'"

    );

    if($qPendingCuti){
        $pendingCuti = mysqli_num_rows($qPendingCuti);
    }

}

// =====================================
// BADGE NOTIFIKASI
// =====================================

$totalNotif = 0;

$karyawan_id = isset($_SESSION['karyawan_id']) ? $_SESSION['karyawan_id'] : '';

if($role == 'karyawan'){

    $qNotif = mysqli_query($conn,

    "SELECT * FROM notifikasi
    WHERE karyawan_id='$karyawan_id'
    AND status='belum_dibaca'"

    );

}else{

    $qNotif = mysqli_query($conn,

    "SELECT * FROM notifikasi
    WHERE role_tujuan='$role'
    AND status='belum_dibaca'"

    );

}

if(isset($qNotif) && $qNotif){
    $totalNotif = mysqli_num_rows($qNotif);
}

?>

<!-- FONT AWESOME -->

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

.sidebar{

    width:260px;
    height:100vh;

    background:linear-gradient(
    180deg,
    #111827,
    #1f2937
    );

    position:fixed;
    left:0;
    top:0;

    padding:25px 20px;

    box-shadow:5px 0 20px rgba(0,0,0,0.15);

    overflow-y:auto;

    z-index:999;

    transition:0.3s;

}

/* LOGO */

.sidebar .logo{

    text-align:center;
    margin-bottom:35px;

}

.sidebar .logo h3{

    color:white;
    font-weight:700;
    margin-top:15px;
    font-size:24px;

}

.logo-circle{

    width:70px;
    height:70px;

    background:#2563eb;

    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    margin:auto;

    font-size:28px;
    color:white;

    box-shadow:0 5px 15px rgba(37,99,235,0.4);

}

/* MENU */

.sidebar-menu{

    display:flex;
    flex-direction:column;
    gap:10px;

}

.sidebar-menu a,
.dark-btn{

    color:#d1d5db;
    text-decoration:none;

    padding:14px 18px;

    border-radius:14px;

    display:flex;
    align-items:center;

    gap:12px;

    font-size:15px;
    font-weight:500;

    transition:0.3s;

    border:none;

    width:100%;

    background:none;

    cursor:pointer;

}

/* HOVER */

.sidebar-menu a:hover,
.dark-btn:hover{

    background:#374151;
    color:white;

    transform:translateX(5px);

}

/* ACTIVE */

.sidebar-menu a.active{

    background:#2563eb;
    color:white;

    box-shadow:0 5px 15px rgba(37,99,235,0.4);

}

/* ICON */

.sidebar-menu i,
.dark-btn i{

    width:20px;
    text-align:center;

}

/* BADGE */

.sidebar-badge{

    margin-left:auto;
    background:#dc2626;
    color:white;
    font-size:11px;
    padding:4px 8px;
    border-radius:999px;
    font-weight:bold;

}

/* FOOTER */

.sidebar-footer{

    margin-top:35px;

    color:#9ca3af;

    text-align:center;

    font-size:12px;

    line-height:1.8;

}

/* CONTENT FIX */

.content{

    margin-left:280px;
    padding:30px;

    transition:0.3s;

}

/* =========================
   DARK MODE
========================= */

.dark-mode{

    background:#0f172a !important;
    color:white !important;

}

.dark-mode .content{

    background:#0f172a !important;

}

.dark-mode .topbar,
.dark-mode .table-container,
.dark-mode .card,
.dark-mode .chart-card{

    background:#1e293b !important;
    color:white !important;

}

.dark-mode .table{

    color:white !important;

}

.dark-mode .table thead{

    background:#020617 !important;
    color:white !important;

}

.dark-mode .table tbody tr{

    background:#1e293b !important;
    color:white !important;

}

.dark-mode .table tbody tr:hover{

    background:#334155 !important;

}

.dark-mode .table td,
.dark-mode .table th{

    border-color:#334155 !important;

}

.dark-mode .footer{

    color:#cbd5e1 !important;

}

.dark-mode .form-control,
.dark-mode .form-select{

    background:#334155 !important;
    border-color:#475569 !important;
    color:white !important;

}

.dark-mode .form-control::placeholder{

    color:#cbd5e1 !important;

}

.dark-mode .sidebar{

    background:linear-gradient(
    180deg,
    #020617,
    #0f172a
    );

}

/* RESPONSIVE */

@media(max-width:768px){

    .sidebar{

        width:100%;
        height:auto;
        position:relative;

    }

    .content{

        margin-left:0;

    }

}

</style>

<div class="sidebar">

    <!-- LOGO -->

    <div class="logo">

        <div class="logo-circle">

            <i class="fa-solid fa-building"></i>

        </div>

        <h3>
            HRIS APP
        </h3>

    </div>

    <!-- MENU -->

    <div class="sidebar-menu">

        <!-- =====================================
             DASHBOARD
        ====================================== -->

        <?php if($role == 'superadmin'){ ?>

            <a href="<?= $base_url ?>pages/dashboard_superadmin.php"

            class="<?= ($current_page == 'dashboard_superadmin.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-house"></i>

                Dashboard

            </a>

        <?php }elseif($role == 'hrd'){ ?>

            <a href="<?= $base_url ?>pages/dashboard_hrd.php"

            class="<?= ($current_page == 'dashboard_hrd.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-house"></i>

                Dashboard

            </a>

        <?php }elseif($role == 'manager'){ ?>

            <a href="<?= $base_url ?>pages/dashboard_manager.php"

            class="<?= ($current_page == 'dashboard_manager.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-house"></i>

                Dashboard

            </a>

        <?php }elseif($role == 'karyawan'){ ?>

            <a href="<?= $base_url ?>pages/dashboard_karyawan.php"

            class="<?= ($current_page == 'dashboard_karyawan.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-house"></i>

                Dashboard Saya

            </a>

        <?php }else{ ?>

            <a href="<?= $base_url ?>index.php"

            class="<?= ($current_page == 'index.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-house"></i>

                Dashboard

            </a>

        <?php } ?>

        <!-- =====================================
             SUPER ADMIN + HRD + MANAGER
        ====================================== -->

        <?php if($role == 'superadmin' || $role == 'hrd' || $role == 'manager'){ ?>

            <!-- KARYAWAN -->

            <a href="<?= $base_url ?>pages/karyawan.php"

            class="<?= ($current_page == 'karyawan.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-users"></i>

                Data Karyawan

            </a>

            <!-- ABSENSI -->

            <a href="<?= $base_url ?>pages/absensi.php"

            class="<?= ($current_page == 'absensi.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-calendar-check"></i>

                Absensi

            </a>

        <?php } ?>

        <!-- =====================================
             SUPER ADMIN + HRD
        ====================================== -->

        <?php if($role == 'superadmin' || $role == 'hrd'){ ?>

            <!-- QR ABSENSI -->

            <a href="<?= $base_url ?>pages/qr_absensi.php"

            class="<?= ($current_page == 'qr_absensi.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-qrcode"></i>

                QR Absensi

            </a>

            <!-- PENGGAJIAN -->

            <a href="<?= $base_url ?>pages/penggajian.php"

            class="<?= ($current_page == 'penggajian.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-money-bill-wave"></i>

                Penggajian

            </a>

        <?php } ?>

        <!-- =====================================
             CUTI SEMUA ROLE
        ====================================== -->

        <a href="<?= $base_url ?>pages/cuti.php"

        class="<?= ($current_page == 'cuti.php')
        ? 'active'
        : '' ?>">

            <i class="fa-solid fa-file-circle-check"></i>

            <?php if($role == 'karyawan'){ ?>

                Ajukan Cuti

            <?php }else{ ?>

                Cuti

            <?php } ?>

        </a>

        <!-- =====================================
             SCAN QR SEMUA ROLE
        ====================================== -->

        <a href="<?= $base_url ?>pages/scan_qr.php"

        class="<?= ($current_page == 'scan_qr.php')
        ? 'active'
        : '' ?>">

            <i class="fa-solid fa-qrcode"></i>

            Scan QR

        </a>

        <!-- =====================================
             SUPER ADMIN + HRD + MANAGER
        ====================================== -->

        <?php if($role == 'superadmin' || $role == 'hrd' || $role == 'manager'){ ?>

            <!-- APPROVAL CUTI -->

            <a href="<?= $base_url ?>pages/approval_cuti.php"

            class="<?= ($current_page == 'approval_cuti.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-circle-check"></i>

                Approval Cuti

                <?php if($pendingCuti > 0){ ?>

                    <span class="sidebar-badge">
                        <?= $pendingCuti ?>
                    </span>

                <?php } ?>

            </a>

        <?php } ?>

        <!-- =====================================
             SUPER ADMIN ONLY
        ====================================== -->

        <?php if($role == 'superadmin'){ ?>

            <!-- USER -->

            <a href="<?= $base_url ?>pages/user.php"

            class="<?= ($current_page == 'user.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-user-gear"></i>

                Manajemen User

            </a>

        <?php } ?>

        <!-- =====================================
             SUPER ADMIN + HRD + MANAGER
        ====================================== -->

        <?php if($role == 'superadmin' || $role == 'hrd' || $role == 'manager'){ ?>

            <!-- REKAP -->

            <a href="<?= $base_url ?>pages/rekap_absensi.php"

            class="<?= ($current_page == 'rekap_absensi.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-chart-column"></i>

                Rekap Bulanan

            </a>

        <?php } ?>

        <!-- =====================================
             NOTIFIKASI
        ====================================== -->

        <a href="<?= $base_url ?>pages/notifikasi.php"

        class="<?= ($current_page == 'notifikasi.php')
        ? 'active'
        : '' ?>">

            <i class="fa-solid fa-bell"></i>

            Notifikasi

            <?php if($totalNotif > 0){ ?>

                <span class="sidebar-badge">
                    <?= $totalNotif ?>
                </span>

            <?php } ?>

        </a>

        <!-- =====================================
             PROFIL SEMUA ROLE
        ====================================== -->

        <a href="<?= $base_url ?>pages/profil.php"

        class="<?= ($current_page == 'profil.php')
        ? 'active'
        : '' ?>">

            <i class="fa-solid fa-user"></i>

            Profil Saya

        </a>

        <!-- =====================================
             LOG AKTIVITAS
        ====================================== -->

        <?php if($role == 'superadmin' || $role == 'hrd'){ ?>

            <a href="<?= $base_url ?>pages/log_aktivitas.php"

            class="<?= ($current_page == 'log_aktivitas.php')
            ? 'active'
            : '' ?>">

                <i class="fa-solid fa-clock-rotate-left"></i>

                Log Aktivitas

            </a>

        <?php } ?>

        <!-- =====================================
             DARK MODE
        ====================================== -->

        <button
        type="button"
        id="toggleDark"
        class="dark-btn">

            <i class="fa-solid fa-moon"></i>

            <span id="darkText">

                Dark Mode

            </span>

        </button>

        <!-- =====================================
             LOGOUT
        ====================================== -->

        <a href="<?= $base_url ?>proses/logout.php"

        onclick="return confirm('Yakin ingin logout?')">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>

    </div>

    <!-- FOOTER -->

    <div class="sidebar-footer">

        HRIS APP © <?= date('Y') ?>

        <br>

        Developed by RRSPW

    </div>

</div>

<script>

// =======================
// DARK MODE
// =======================

const toggleBtn =
document.getElementById('toggleDark');

const darkText =
document.getElementById('darkText');

// LOAD MODE

if(localStorage.getItem('darkMode') === 'enabled'){

    document.body.classList.add('dark-mode');

    if(darkText){

        darkText.innerHTML =
        'Light Mode';

    }

}

// TOGGLE BUTTON

if(toggleBtn){

    toggleBtn.addEventListener('click', () => {

        document.body.classList.toggle('dark-mode');

        // SAVE MODE

        if(document.body.classList.contains('dark-mode')){

            localStorage.setItem(
            'darkMode',
            'enabled'
            );

            if(darkText){

                darkText.innerHTML =
                'Light Mode';

            }

        }else{

            localStorage.setItem(
            'darkMode',
            'disabled'
            );

            if(darkText){

                darkText.innerHTML =
                'Dark Mode';

            }

        }

    });

}

</script>