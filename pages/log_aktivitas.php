<?php

include '../config/koneksi.php';

if(!isset($_SESSION['login'])){

    header("Location:../login.php");
    exit;

}

// HANYA SUPERADMIN & HRD

if(
    $_SESSION['role'] != 'superadmin'
    &&
    $_SESSION['role'] != 'hrd'
){

    echo "
    <script>
        alert('Anda tidak memiliki akses!');
        window.location='../index.php';
    </script>
    ";

    exit;

}

// DATA LOG

$data = mysqli_query($conn,

"SELECT
log_aktivitas.*,
users.username,
users.role

FROM log_aktivitas

LEFT JOIN users
ON log_aktivitas.user_id = users.id

ORDER BY log_aktivitas.id DESC"

);

?>

<!DOCTYPE html>
<html>
<head>

    <title>Log Aktivitas</title>

    <meta charset="utf-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="../assets/style.css">

    <style>

        body{
            background:#f4f6f9;
        }

        .table-container{
            background:white;
            border-radius:20px;
            padding:25px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        body.dark-mode{
            background:#0f172a !important;
            color:white !important;
        }

        body.dark-mode .table-container{
            background:#1e293b !important;
            color:white !important;
        }

        body.dark-mode .table{
            color:white !important;
        }

        body.dark-mode .table td,
        body.dark-mode .table th{
            border-color:#334155 !important;
        }

        body.dark-mode .table thead{
            background:#020617 !important;
            color:white !important;
        }

    </style>

</head>
<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="content">

    <div class="topbar d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="fw-bold mb-1">
                Log Aktivitas Sistem
            </h4>

            <small class="text-muted">
                Riwayat seluruh aktivitas penting sistem
            </small>

        </div>

        <a href="log_aktivitas.php"
        class="btn btn-primary">

            Refresh

        </a>

    </div>

    <div class="table-container">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark text-center">

                    <tr>

                        <th width="80">No</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>Waktu</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $no = 1;

                    if(mysqli_num_rows($data) == 0){

                    ?>

                    <tr>

                        <td colspan="5"
                        class="text-center text-muted">

                            Belum ada log aktivitas

                        </td>

                    </tr>

                    <?php } ?>

                    <?php while($d = mysqli_fetch_array($data)){ ?>

                    <tr>

                        <td class="text-center">
                            <?= $no++ ?>
                        </td>

                        <td>

                            <?= ($d['username'] != NULL)
                            ? $d['username']
                            : '-' ?>

                        </td>

                        <td class="text-center">

                            <?php

                            if($d['role'] == 'superadmin'){

                                echo "<span class='badge bg-danger'>Super Admin</span>";

                            }elseif($d['role'] == 'hrd'){

                                echo "<span class='badge bg-primary'>HRD</span>";

                            }elseif($d['role'] == 'manager'){

                                echo "<span class='badge bg-warning text-dark'>Manager</span>";

                            }else{

                                echo "<span class='badge bg-success'>Karyawan</span>";

                            }

                            ?>

                        </td>

                        <td>

                            <?= $d['aktivitas'] ?>

                        </td>

                        <td class="text-center">

                            <?= $d['created_at'] ?>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>