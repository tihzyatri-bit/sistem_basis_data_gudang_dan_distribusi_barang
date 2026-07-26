<?php
if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}

// QUERY FINAL YANG SUDAH TERUJI BERHASIL DI PHPADMIN
$query = "
    SELECT 
        p.tgl_penerimaan AS tgl, 
        'masuk' AS jenis_mutasi, 
        dp.id_barang, 
        dp.jumlah_diterima AS jumlah, 
        p.nomor_penerimaan AS no_ref, 
        b.nama_barang, 
        b.kode_barang, 
        g.nama_gudang,
        'Penerimaan dari Supplier' AS keterangan
    FROM tbl_detail_penerimaan dp
    JOIN tbl_penerimaan p ON dp.id_penerimaan = p.id_penerimaan
    LEFT JOIN tbl_barang b ON dp.id_barang = b.id_barang
    LEFT JOIN tbl_gudang g ON p.id_gudang = g.id_gudang

    UNION ALL

    SELECT 
        k.tgl_pengiriman AS tgl, 
        'keluar' AS jenis_mutasi, 
        dk.id_barang, 
        dk.jumlah_kirim AS jumlah, 
        k.nomor_pengiriman AS no_ref, 
        b.nama_barang, 
        b.kode_barang, 
        g.nama_gudang,
        'Pengeluaran / Penjualan Stok' AS keterangan
    FROM tbl_detail_pengiriman dk
    JOIN tbl_pengiriman k ON dk.id_pengiriman = k.id_pengiriman
    LEFT JOIN tbl_barang b ON dk.id_barang = b.id_barang
    LEFT JOIN tbl_gudang g ON k.id_gudang = g.id_gudang

    UNION ALL

    SELECT 
        t.tgl_transfer AS tgl, 
        'transfer' AS jenis_mutasi, 
        dt.id_barang, 
        dt.jumlah AS jumlah, 
        t.nomor_transfer AS no_ref, 
        b.nama_barang, 
        b.kode_barang, 
        g.nama_gudang,
        'Transfer Antar Gudang' AS keterangan
    FROM tbl_detail_transfer_gudang dt
    JOIN tbl_transfer_gudang t ON dt.id_transfer = t.id_transfer
    LEFT JOIN tbl_barang b ON dt.id_barang = b.id_barang
    LEFT JOIN tbl_gudang g ON t.id_gudang_asal = g.id_gudang

    ORDER BY tgl DESC
";

$result = mysqli_query($koneksi, $query);
?>

<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-list-check text-warning me-2"></i>Riwayat Mutasi Stok
            </h4>
            <p class="text-muted small mb-0">Catatan riwayat pergerakan stok barang terhubung (Barang Masuk, Barang Keluar, & Transfer Gudang).</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Tanggal Transaksi</th>
                            <th>Kode / Nama Barang</th>
                            <th>Gudang</th>
                            <th>Jenis Mutasi</th>
                            <th>Jumlah</th>
                            <th>No. Referensi & Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="ps-4 text-muted small">
                                        <i class="fa-regular fa-calendar-days me-1"></i>
                                        <?= !empty($row['tgl']) && $row['tgl'] != '0000-00-00' ? date('d/m/Y', strtotime($row['tgl'])) : '-'; ?>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_barang'] ?? 'Barang Tidak Ditemukan'); ?></div>
                                        <small class="text-muted font-monospace"><?= htmlspecialchars($row['kode_barang'] ?? '-'); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($row['nama_gudang'] ?? 'Gudang Utama'); ?></span>
                                    </td>
                                    <td>
                                        <?php 
                                        $jenis = strtolower($row['jenis_mutasi']);
                                        if ($jenis == 'masuk') {
                                            echo '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa-solid fa-arrow-down me-1"></i> Barang Masuk</span>';
                                        } elseif ($jenis == 'keluar') {
                                            echo '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="fa-solid fa-arrow-up me-1"></i> Barang Keluar</span>';
                                        } else {
                                            echo '<span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1"><i class="fa-solid fa-arrows-rotate me-1"></i> Transfer Gudang</span>';
                                        }
                                        ?>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        <?= number_format($row['jumlah'] ?? 0); ?>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-primary small"><?= htmlspecialchars($row['no_ref'] ?? '-'); ?></div>
                                        <span class="text-muted small"><?= htmlspecialchars($row['keterangan']); ?></span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-folder-open fa-2x mb-2 d-block text-secondary opacity-50"></i>
                                    Belum ada riwayat mutasi stok. Silakan lakukan transaksi Barang Masuk, Barang Keluar, atau Transfer Gudang terlebih dahulu.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>