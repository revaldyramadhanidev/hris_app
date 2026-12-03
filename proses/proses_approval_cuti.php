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
    &&
    $_SESSION['role'] != 'manager'
){

    echo "
    <script>
        alert('Anda tidak memiliki akses!');
        window.location='../index.php';
    </script>
    ";

    exit;

}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $id = $_POST['id'];
    $aksi = $_POST['aksi'];
    $catatan = trim($_POST['catatan']);
    $approved_by = $_SESSION['username'];

    $data = mysqli_query($conn,

    "SELECT
    cuti.*,
    karyawan.nama

    FROM cuti

    LEFT JOIN karyawan
    ON cuti.karyawan_id = karyawan.id

    WHERE cuti.id='$id'"

    );

    $d = mysqli_fetch_array($data);

    if(!$d){

        echo "
        <script>
            alert('Data cuti tidak ditemukan!');
            window.location='../pages/approval_cuti.php';
        </script>
        ";

        exit;

    }

    if($d['status'] != 'Pending'){

        echo "
        <script>
            alert('Cuti sudah diproses!');
            window.location='../pages/approval_cuti.php';
        </script>
        ";

        exit;

    }

    if($aksi == 'setujui'){

        $status = 'Disetujui';

    }elseif($aksi == 'tolak'){

        $status = 'Ditolak';

    }else{

        echo "
        <script>
            alert('Aksi tidak valid!');
            window.location='../pages/approval_cuti.php';
        </script>
        ";

        exit;

    }

    if($status == 'Disetujui'){

        $karyawan_id = $d['karyawan_id'];
        $total_hari = $d['total_hari'];
        $jenis_cuti = $d['jenis_cuti'];

        if($jenis_cuti == 'Cuti Tahunan'){

            $cekKaryawan = mysqli_query($conn,

            "SELECT * FROM karyawan
            WHERE id='$karyawan_id'"

            );

            $karyawan = mysqli_fetch_array($cekKaryawan);

            if(!$karyawan){

                echo "
                <script>
                    alert('Data karyawan tidak ditemukan!');
                    window.location='../pages/approval_cuti.php';
                </script>
                ";

                exit;

            }

            if($karyawan['jatah_cuti'] < $total_hari){

                echo "
                <script>
                    alert('Jatah cuti tidak mencukupi!');
                    window.location='../pages/approval_cuti.php';
                </script>
                ";

                exit;

            }

            mysqli_query($conn,

            "UPDATE karyawan
            SET jatah_cuti = jatah_cuti - $total_hari
            WHERE id='$karyawan_id'"

            );

        }

    }

    $update = mysqli_query($conn,

    "UPDATE cuti SET
    status='$status',
    catatan_approval='$catatan',
    approved_by='$approved_by',
    approved_at=NOW()
    WHERE id='$id'"

    );

    if($update){

        // ==========================
        // NOTIFIKASI KE KARYAWAN
        // ==========================

        $pesan =
        "Pengajuan " .
        $d['jenis_cuti'] .
        " kamu telah " .
        strtolower($status) .
        " oleh " .
        $approved_by .
        ".";

        if($catatan != ''){

            $pesan .= " Catatan: " . $catatan;

        }

        mysqli_query($conn,

        "INSERT INTO notifikasi(
            karyawan_id,
            role_tujuan,
            pesan,
            status
        ) VALUES (
            '".$d['karyawan_id']."',
            NULL,
            '$pesan',
            'belum_dibaca'
        )"

        );

        // ==========================
        // LOG AKTIVITAS
        // ==========================

        $user_id = $_SESSION['user_id'];

        $aktivitas =
        $approved_by .
        " " .
        strtolower($status) .
        " pengajuan " .
        $d['jenis_cuti'] .
        " milik " .
        $d['nama'];

        if($catatan != ''){

            $aktivitas .= " dengan catatan: " . $catatan;

        }

        mysqli_query($conn,

        "INSERT INTO log_aktivitas(
            user_id,
            aktivitas
        ) VALUES (
            '$user_id',
            '$aktivitas'
        )"

        );

        echo "
        <script>
            alert('Approval cuti berhasil diproses!');
            window.location='../pages/approval_cuti.php';
        </script>
        ";

        exit;

    }else{

        die(mysqli_error($conn));

    }

}else{

    header("Location:../pages/approval_cuti.php");
    exit;

}

?>