<?php
if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}

// Query mengambil data transfer gudang
$query = "SELECT t.*, 
                 g1.nama_gudang AS gudang_asal, 
                 g2.nama_gudang AS gudang_tujuan 
          FROM tbl_transfer_gudang t
          LEFT JOIN tbl_gudang g1 ON t.id_gudang_asal = g1.id_gudang
          LEFT JOIN tbl_gudang g2 ON t.id_gudang_tujuan = g2.id_gudang
          ORDER BY t.id_transfer DESC";

$result = @mysqli_query($koneksi, $query);
?>

<div class="container-fluid px-0">
    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">
                <i class="fa-solid fa-arrows-rotate text-info me-2"></i>Transfer Gudang
            </h4>
            <p class="text-muted small mb-0">Kelola pemindahan stok barang antar lokasi gudang.</p>
        </div>
        <a href="index.php?page=tambah_transfer" class="btn btn-info text-white fw-semibold rounded-3 shadow-sm">
            <i class="fa-solid fa-plus me-1"></i> Transfer Baru
        </a>
    </div>

    <!-- TABEL -->
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No. Transfer</th>
                            <th>Tanggal</th>
                            <th>Gudang Asal</th>
                            <th>Gudang Tujuan</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-primary"><?= htmlspecialchars($row['nomor_transfer'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row['tgl_transfer'] ?? '-'); ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($row['gudang_asal'] ?? '-'); ?></span></td>
                                    <td><span class="badge bg-success"><?= htmlspecialchars($row['gudang_tujuan'] ?? '-'); ?></span></td>
                                    <td><?= htmlspecialchars($row['catatan'] ?? '-'); ?></td>
                        
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat transfer gudang.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>