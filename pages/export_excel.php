<?php

include '../config/koneksi.php';

// ==========================
// FILTER
// ==========================

$bulan = isset($_GET['bulan'])
? $_GET['bulan']
: date('m');

$tahun = isset($_GET['tahun'])
? $_GET['tahun']
: date('Y');

// ==========================
// HEADER EXCEL
// ==========================

header("Content-type: application/vnd-ms-excel");

header(
"Content-Disposition: attachment; filename=Rekap_Absensi.xls"
);

// ==========================
// QUERY
// ==========================

$data = mysqli_query($conn,

"SELECT

karyawan.nama,

SUM(
CASE
WHEN absensi.status='Hadir'
THEN 1 ELSE 0
END
) AS hadir,

SUM(
CASE
WHEN absensi.status='Terlambat'
THEN 1 ELSE 0
END
) AS terlambat,

SUM(
CASE
WHEN absensi.status='Izin'
THEN 1 ELSE 0
END
) AS izin,

SUM(
CASE
WHEN absensi.status='Sakit'
THEN 1 ELSE 0
END
) AS sakit,

SUM(
CASE
WHEN absensi.status='Alpa'
THEN 1 ELSE 0
END
) AS alpa

FROM absensi

LEFT JOIN karyawan
ON absensi.karyawan_id = karyawan.id

WHERE MONTH(absensi.tanggal)='$bulan'
AND YEAR(absensi.tanggal)='$tahun'

GROUP BY absensi.karyawan_id

ORDER BY karyawan.nama ASC"

);

?>

<h2>
    Rekap Absensi Karyawan
</h2>

<p>
    Bulan : <?= $bulan ?> / <?= $tahun ?>
</p>

<table border="1" cellpadding="8">

    <tr style="background:#222; color:white;">

        <th>No</th>
        <th>Nama</th>
        <th>Hadir</th>
        <th>Terlambat</th>
        <th>Izin</th>
        <th>Sakit</th>
        <th>Alpa</th>

    </tr>

    <?php

    $no = 1;

    while($d = mysqli_fetch_array($data)){

    ?>

    <tr>

        <td>
            <?= $no++ ?>
        </td>

        <td>
            <?= $d['nama'] ?>
        </td>

        <td>
            <?= $d['hadir'] ?>
        </td>

        <td>
            <?= $d['terlambat'] ?>
        </td>

        <td>
            <?= $d['izin'] ?>
        </td>

        <td>
            <?= $d['sakit'] ?>
        </td>

        <td>
            <?= $d['alpa'] ?>
        </td>

    </tr>

    <?php } ?>

</table>