<?php
require_once 'koneksi.php';

// Header penanda download file Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Audit_Log.xls");

// Ambil data dari tabel audit log
$query = "SELECT * FROM tbl_audit_log ORDER BY id_log DESC";
$result = mysqli_query($koneksi, $query);
?>

<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>No</th>
            <th>ID Log</th>
            <th>Tabel yang Diubah</th>
            <th>Aksi</th>
            <th>Keterangan</th>
            <th>Pengguna</th>
            <th>Waktu</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) { 
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['id_log'] ?? ''; ?></td>
            <td><?= $row['tabel_yang_diubah'] ?? ''; ?></td>
            <td><?= $row['aksi'] ?? ''; ?></td>
            <td><?= $row['keterangan'] ?? ''; ?></td>
            <td><?= $row['pengguna'] ?? ''; ?></td>
            <td><?= $row['waktu'] ?? ''; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>