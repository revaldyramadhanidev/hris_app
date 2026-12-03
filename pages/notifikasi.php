<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location:../login.php");
    exit;
}

$role = $_SESSION['role'];
$karyawan_id = isset($_SESSION['karyawan_id']) ? $_SESSION['karyawan_id'] : '';

// AMBIL NOTIFIKASI

if($role == 'karyawan'){

    $data = mysqli_query($conn,

    "SELECT * FROM notifikasi
    WHERE karyawan_id='$karyawan_id'
    ORDER BY id DESC"

    );

}else{

    $data = mysqli_query($conn,

    "SELECT * FROM notifikasi
    WHERE role_tujuan='$role'
    ORDER BY id DESC"

    );

}

// TANDAI DIBACA

if($role == 'karyawan'){

    mysqli_query($conn,

    "UPDATE notifikasi
    SET status='dibaca'
    WHERE karyawan_id='$karyawan_id'"

    );

}else{

    mysqli_query($conn,

    "UPDATE notifikasi
    SET status='dibaca'
    WHERE role_tujuan='$role'"

    );

}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Notifikasi</title>

    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet" href="../assets/style.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>

        .notif-card{
            border-radius:16px;
            padding:18px;
            margin-bottom:15px;
            border:1px solid #e5e7eb;
        }

        .notif-new{
            background:#fff7ed;
            border-left:6px solid #f97316;
        }

        .notif-read{
            background:#f8fafc;
            border-left:6px solid #94a3b8;
        }

        body.dark-mode .notif-read{
            background:#334155 !important;
            color:white !important;
            border-color:#475569 !important;
        }

        body.dark-mode .notif-new{
            background:#422006 !important;
            color:white !important;
            border-color:#f97316 !important;
        }

    </style>

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <div class="topbar">

        <h4>Notifikasi</h4>

        <a href="notifikasi.php" class="btn btn-primary">
            Refresh
        </a>

    </div>

    <div class="card shadow border-0">

        <div class="card-body">

            <h5 class="mb-4">
                Daftar Notifikasi
            </h5>

            <?php if(mysqli_num_rows($data) == 0){ ?>

                <div class="alert alert-info">
                    Belum ada notifikasi.
                </div>

            <?php } ?>

            <?php while($d = mysqli_fetch_array($data)){ ?>

                <div class="notif-card <?= ($d['status'] == 'belum_dibaca') ? 'notif-new' : 'notif-read' ?>">

                    <div class="d-flex justify-content-between align-items-start gap-3">

                        <div>

                            <?php if($d['status'] == 'belum_dibaca'){ ?>

                                <span class="badge bg-warning text-dark mb-2">
                                    Baru
                                </span>

                            <?php }else{ ?>

                                <span class="badge bg-secondary mb-2">
                                    Dibaca
                                </span>

                            <?php } ?>

                            <p class="mb-1">
                                <?= $d['pesan'] ?>
                            </p>

                            <small class="text-muted">
                                <?= $d['created_at'] ?>
                            </small>

                        </div>

                        <a href="../proses/hapus_notifikasi.php?id=<?= $d['id'] ?>"
                        class="btn btn-danger btn-sm tombol-hapus">

                            <i class="fa-solid fa-trash"></i>

                        </a>

                    </div>

                </div>

            <?php } ?>

        </div>

    </div>

</div>

<script>

document.querySelectorAll('.tombol-hapus').forEach(function(btn){

    btn.addEventListener('click', function(e){

        e.preventDefault();

        const href = this.getAttribute('href');

        Swal.fire({
            title:'Hapus notifikasi?',
            text:'Notifikasi yang dihapus tidak bisa dikembalikan.',
            icon:'warning',
            showCancelButton:true,
            confirmButtonText:'Ya, hapus',
            cancelButtonText:'Batal',
            confirmButtonColor:'#dc2626',
            cancelButtonColor:'#64748b'
        }).then((result) => {

            if(result.isConfirmed){
                window.location.href = href;
            }

        });

    });

});

</script>

</body>
</html>