<?php
if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}

// FUNGSI AMAN UNTUK MENGHITUNG DATA
function hitung_data_aman($koneksi, $query) {
    $exec = mysqli_query($koneksi, $query);
    if ($exec && mysqli_num_rows($exec) > 0) {
        $row = mysqli_fetch_row($exec);
        return intval($row[0]);
    }
    return 0;
}

// 1. DATA STATISTIK UTAMA
$total_barang   = hitung_data_aman($koneksi, "SELECT COUNT(*) FROM tbl_barang");
$total_gudang   = hitung_data_aman($koneksi, "SELECT COUNT(*) FROM tbl_gudang");
$total_masuk    = hitung_data_aman($koneksi, "SELECT COUNT(*) FROM tbl_penerimaan");
$total_keluar   = hitung_data_aman($koneksi, "SELECT COUNT(*) FROM tbl_pengiriman"); // Sesuaikan jika tabel keluar berbeda

// 2. QUERY STOK MENIPIS & PENERIMAAN TERBARU
$q_stok_tipis = mysqli_query($koneksi, "SELECT * FROM tbl_barang WHERE stok <= 5 ORDER BY stok ASC LIMIT 5");
$q_penerimaan = mysqli_query($koneksi, "
    SELECT p.*, g.nama_gudang 
    FROM tbl_penerimaan p 
    LEFT JOIN tbl_gudang g ON p.id_gudang = g.id_gudang 
    ORDER BY p.id_penerimaan DESC LIMIT 5
");
?>

<div class="container-fluid px-0">
    
    <!-- HEADER SELAMAT DATANG & TANGGAL -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <span class="badge bg-secondary-subtle text-secondary mb-1 px-2 py-1 small">System Active</span>
            <h3 class="fw-bold mb-1 text-dark">Sistem Manajemen Gudang</h3>
            <p class="text-muted small mb-0">Ringkasan operasional stok, lokasi gudang, dan riwayat mutasi barang secara real-time.</p>
        </div>
        <div class="text-end bg-white px-3 py-2 rounded-3 shadow-sm border-0">
            <span class="text-muted d-block small">TANGGAL HARI INI</span>
            <span class="fw-bold text-dark"><i class="fa-regular fa-calendar-days text-primary me-1"></i> <?= date('d M Y'); ?></span>
        </div>
    </div>

    <!-- 4 KOTAK KARTU UTAMA ATAS -->
    <div class="row g-3 mb-4">
        <!-- Master Barang -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold d-block text-uppercase">Master Barang</span>
                        <h2 class="fw-bold mb-1 text-dark"><?= number_format($total_barang); ?></h2>
                        <span class="text-muted small"><i class="fa-solid fa-boxes-stacked text-primary me-1"></i> Jenis Barang</span>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3">
                        <i class="fa-solid fa-box-archive fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lokasi Gudang -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold d-block text-uppercase">Lokasi Gudang</span>
                        <h2 class="fw-bold mb-1 text-dark"><?= number_format($total_gudang); ?></h2>
                        <span class="text-muted small"><i class="fa-solid fa-warehouse text-info me-1"></i> Area Penyimpanan</span>
                    </div>
                    <div class="bg-info bg-opacity-10 text-info p-3 rounded-3">
                        <i class="fa-solid fa-building fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Barang Masuk -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold d-block text-uppercase">Barang Masuk</span>
                        <h2 class="fw-bold mb-1 text-dark"><?= number_format($total_masuk); ?></h2>
                        <span class="text-muted small"><i class="fa-solid fa-truck-ramp-box text-success me-1"></i> Transaksi RCV</span>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                        <i class="fa-solid fa-truck-field fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Barang Keluar -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 bg-white p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold d-block text-uppercase">Barang Keluar</span>
                        <h2 class="fw-bold mb-1 text-dark"><?= number_format($total_keluar); ?></h2>
                        <span class="text-muted small"><i class="fa-solid fa-paper-plane text-warning me-1"></i> Transaksi Dispatch</span>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3">
                        <i class="fa-solid fa-truck-fast fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MENU AKSES CEPAT MODUL -->
    <div class="mb-4">
        <h6 class="fw-bold text-dark mb-3">
            <i class="fa-solid fa-bolt text-warning me-1"></i> Akses Cepat Modul
        </h6>
        <div class="row g-3">
            <div class="col-md-3">
                <a href="index.php?page=barang" class="card border-0 shadow-sm rounded-3 bg-white text-decoration-none p-3 h-100 hover-card">
                    <div class="mb-2 text-primary"><i class="fa-solid fa-boxes-stacked fa-lg"></i></div>
                    <h6 class="fw-bold text-dark mb-1">Data Barang</h6>
                    <p class="text-muted small mb-0">Kelola master barang & stok</p>
                </a>
            </div>
            <div class="col-md-3">
                <a href="index.php?page=penerimaan" class="card border-0 shadow-sm rounded-3 bg-white text-decoration-none p-3 h-100 hover-card">
                    <div class="mb-2 text-success"><i class="fa-solid fa-truck-ramp-box fa-lg"></i></div>
                    <h6 class="fw-bold text-dark mb-1">Barang Masuk</h6>
                    <p class="text-muted small mb-0">Input penerimaan supplier</p>
                </a>
            </div>
            <div class="col-md-3">
                <a href="index.php?page=pengiriman" class="card border-0 shadow-sm rounded-3 bg-white text-decoration-none p-3 h-100 hover-card">
                    <div class="mb-2 text-warning"><i class="fa-solid fa-paper-plane fa-lg"></i></div>
                    <h6 class="fw-bold text-dark mb-1">Barang Keluar</h6>
                    <p class="text-muted small mb-0">Input pengeluaran stok</p>
                </a>
            </div>
            <div class="col-md-3">
                <a href="index.php?page=transfer" class="card border-0 shadow-sm rounded-3 bg-white text-decoration-none p-3 h-100 hover-card">
                    <div class="mb-2 text-info"><i class="fa-solid fa-arrow-right-arrow-left fa-lg"></i></div>
                    <h6 class="fw-bold text-dark mb-1">Transfer Gudang</h6>
                    <p class="text-muted small mb-0">Mutasi antar lokasi gudang</p>
                </a>
            </div>
        </div>
    </div>

    <!-- BAGIAN BAWAH: TABEL STOK MENIPIS & PENERIMAAN TERBARU -->
    <div class="row g-4">
        <!-- Peringatan Stok Menipis -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-danger">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i> Peringatan Stok Menipis
                    </h6>
                    <a href="index.php?page=barang&filter=stok_tipis" class="small text-decoration-none fw-semibold">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Barang</th>
                                    <th class="text-center">Stok</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($q_stok_tipis && mysqli_num_rows($q_stok_tipis) > 0): ?>
                                    <?php while ($b = mysqli_fetch_assoc($q_stok_tipis)): ?>
                                        <tr>
                                            <td class="ps-3 fw-bold text-dark"><?= htmlspecialchars($b['nama_barang']); ?></td>
                                            <td class="text-center fw-bold text-danger"><?= number_format($b['stok']); ?> <?= htmlspecialchars($b['satuan'] ?? 'unit'); ?></td>
                                            <td class="text-center">
                                                <?php if ($b['stok'] == 0): ?>
                                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Habis</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">Menipis</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted small">Semua stok barang aman.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Penerimaan Barang Terbaru -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark">
                        <i class="fa-solid fa-clock-rotate-left me-1 text-primary"></i> Penerimaan Barang Terbaru
                    </h6>
                    <a href="index.php?page=penerimaan" class="small text-decoration-none fw-semibold">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No. Ref</th>
                                    <th>Gudang</th>
                                    <th class="text-end pe-3">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($q_penerimaan && mysqli_num_rows($q_penerimaan) > 0): ?>
                                    <?php while ($p = mysqli_fetch_assoc($q_penerimaan)): ?>
                                        <tr>
                                            <td class="ps-3 fw-bold text-primary"><?= htmlspecialchars($p['nomor_penerimaan']); ?></td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    <?= htmlspecialchars($p['nama_gudang'] ?? 'Gudang Utama'); ?>
                                                </span>
                                            </td>
                                            <td class="text-end pe-3 text-muted small"><?= date('d/m/Y', strtotime($p['tgl_penerimaan'])); ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted small">Belum ada transaksi penerimaan.</td>
                            </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>