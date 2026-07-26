<?php
if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}

// Filter jika diklik dari Peringatan Stok Menipis
$filter = $_GET['filter'] ?? '';
if ($filter === 'stok_tipis') {
    $q_barang = "SELECT b.*, k.nama_kategori 
                 FROM tbl_barang b 
                 LEFT JOIN tbl_kategori_barang k ON b.id_kategori = k.id_kategori 
                 WHERE b.stok <= 5 
                 ORDER BY b.stok ASC";
} else {
    $q_barang = "SELECT b.*, k.nama_kategori 
                 FROM tbl_barang b 
                 LEFT JOIN tbl_kategori_barang k ON b.id_kategori = k.id_kategori 
                 ORDER BY b.id_barang DESC";
}

$result = mysqli_query($koneksi, $q_barang);
?>

<div class="container-fluid px-0">
    <!-- HEADER HALAMAN -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Data Master Barang</h4>
            <p class="text-muted small mb-0">Kelola inventaris, harga master, dan pantau ketersediaan stok barang.</p>
        </div>
        <div>
            <?php if ($filter === 'stok_tipis'): ?>
                <a href="index.php?page=barang" class="btn btn-outline-secondary me-2 btn-sm">
                    ← Tampilkan Semua Barang
                </a>
            <?php endif; ?>
            <a href="index.php?page=tambah_barang" class="btn btn-primary fw-semibold">
                + Tambah Barang Baru
            </a>
        </div>
    </div>

    <!-- TABEL DATA BARANG -->
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th class="text-center">Jumlah Stok</th>
                            <th class="text-center">Status Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-primary">
                                        <?= htmlspecialchars($row['kode_barang']); ?>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        <?= htmlspecialchars($row['nama_barang']); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <?= htmlspecialchars($row['nama_kategori'] ?? 'Umum'); ?>
                                        </span>
                                    </td>
                                    <td class="text-muted">
                                        Rp <?= number_format($row['harga_beli'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-success fw-bold">
                                        Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?>
                                    </td>
                                    
                                    <!-- JUMLAH STOK BARANG -->
                                    <td class="text-center fw-bold fs-6">
                                        <?= number_format($row['stok'] ?? 0); ?> 
                                        <small class="text-muted fw-normal"><?= htmlspecialchars($row['satuan'] ?? 'PCS'); ?></small>
                                    </td>

                                    <!-- INDIKATOR STATUS STOK -->
                                    <td class="text-center">
                                        <?php 
                                        $stok = $row['stok'] ?? 0;
                                        if ($stok == 0): ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Habis</span>
                                        <?php elseif ($stok <= 5): ?>
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">Menipis</span>
                                        <?php else: ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Aman</span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- AKSI -->
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?page=edit_barang&id=<?= $row['id_barang']; ?>" class="btn btn-outline-warning btn-sm">Edit</a>
                                            <a href="index.php?page=barang&action=delete&id=<?= $row['id_barang']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin hapus barang ini?');">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada data barang.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>