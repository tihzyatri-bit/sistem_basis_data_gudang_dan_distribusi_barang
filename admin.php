<?php
if (!isset($conn) && isset($koneksi)) {
    $conn = $koneksi;
}
?>

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0"><i class="fa-solid fa-shield-halved me-2"></i> Halaman Admin - Riwayat Audit Log Sistem</h5>
    </div>
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Halaman Admin - Riwayat Audit Log Sistem</h3>
                 <!-- Tombol Export Excel -->
        <a href="export_audit_log.php" class="btn btn-success btn-sm">
            <i class="fa-solid fa-file-excel me-1"></i> Export Excel
        </a>
    </div>
        <p class="text-muted">Berikut adalah daftar riwayat aktivitas atau perubahan data yang tercatat pada database.</p>
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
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
                    $query_audit = mysqli_query($conn, "SELECT * FROM tbl_audit_log ORDER BY id_log DESC LIMIT 20");
                    
                    if ($query_audit && mysqli_num_rows($query_audit) > 0) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($query_audit)) {
                            echo "<tr>";
                            echo "<td>{$no}</td>";
                            echo "<td>" . ($row['id_log'] ?? '-') . "</td>";
                            echo "<td><span class='badge bg-secondary'>" . ($row['tabel_yang_diubah'] ?? '-') . "</span></td>";
                            echo "<td><strong>" . ($row['aksi'] ?? '-') . "</strong></td>";
                            echo "<td>" . ($row['keterangan'] ?? '-') . "</td>";
                            echo "<td>" . ($row['pengguna'] ?? '-') . "</td>";
                            echo "<td>" . ($row['waktu'] ?? '-') . "</td>";
                            echo "</tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center text-muted py-4'>Belum ada riwayat log yang tercatat di database.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>