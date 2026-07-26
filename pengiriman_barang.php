<?php
if (!isset($koneksi)) {
    include_once 'koneksi.php';
}

// Query JOIN untuk menggabungkan tbl_pengiriman, tbl_customer, tbl_detail_pengiriman, dan tbl_barang
$query = "SELECT 
            p.id_pengiriman,
            p.nomor_pengiriman,
            p.tgl_pengiriman,
            c.nama_customer,
            b.nama_barang,
            dp.jumlah_kirim
          FROM tbl_pengiriman p
          LEFT JOIN tbl_customer c ON p.id_customer = c.id_customer
          LEFT JOIN tbl_detail_pengiriman dp ON p.id_pengiriman = dp.id_pengiriman
          LEFT JOIN tbl_barang b ON dp.id_barang = b.id_barang
          ORDER BY p.id_pengiriman DESC";

$result = mysqli_query($koneksi, $query);
?>

<div class="container-fluid pt-4 px-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="mb-0">Data Barang Keluar</h4>
            <small class="text-muted">Kelola riwayat pengiriman barang keluar gudang.</small>
        </div>
        <a href="index.php?page=tambah_pengiriman" class="btn btn-primary">+ Pengiriman Baru</a>
    </div>

    <div class="bg-light rounded h-100 p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No. Pengiriman</th>
                        <th>Tanggal</th>
                        <th>Tujuan / Customer</th>
                        <th>Nama Barang</th>
                        <th>Jumlah Kirim</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><strong class="text-primary"><?= htmlspecialchars($row['nomor_pengiriman']); ?></strong></td>
                                <td><?= date('d/m/Y', strtotime($row['tgl_pengiriman'])); ?></td>
                                <td><?= htmlspecialchars($row['nama_customer'] ?? '-'); ?></td>
                                <td>
                                    <?php if (!empty($row['nama_barang'])): ?>
                                        <span class="badge bg-info text-dark"><?= htmlspecialchars($row['nama_barang']); ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Belum Ditentukan</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= $row['jumlah_kirim'] ?? 0; ?></strong></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-3">Belum ada data pengiriman barang.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>