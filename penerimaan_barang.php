<?php
if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}

// 1. PROSES HAPUS DATA JIKA TOMBOL HAPUS DIKLIK
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id_hapus = intval($_GET['id'] ?? 0);
    
    if ($id_hapus > 0) {
        $q_delete = "DELETE FROM tbl_penerimaan WHERE id_penerimaan = '$id_hapus'";
        if (mysqli_query($koneksi, $q_delete)) {
            echo "<script>
                    alert('Data penerimaan berhasil dihapus!');
                    window.location.href='index.php?page=penerimaan';
                  </script>";
            exit();
        } else {
            echo "<script>alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');</script>";
        }
    }
}

// 2. QUERY AMBIL SEMUA DATA PENERIMAAN
$query = "
    SELECT 
        p.*, 
        s.nama_supplier, 
        g.nama_gudang, 
        u.nama_lengkap AS petugas,
        b.nama_barang
    FROM tbl_penerimaan p
    LEFT JOIN tbl_supplier s ON p.id_supplier = s.id_supplier
    LEFT JOIN tbl_gudang g ON p.id_gudang = g.id_gudang
    LEFT JOIN tbl_pengguna u ON p.id_pengguna = u.id_pengguna
    LEFT JOIN tbl_barang b ON p.id_barang = b.id_barang
    ORDER BY p.id_penerimaan DESC
";

$result = mysqli_query($koneksi, $query);
?>

<div class="container-fluid px-0">
    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Penerimaan Barang Masuk</h4>
            <p class="text-muted small mb-0">Kelola transaksi barang masuk dari supplier secara terintegrasi.</p>
        </div>
        <div>
            <a href="index.php?page=barang" class="btn btn-outline-secondary me-2">
                <i class="fa-solid fa-boxes-stacked me-1"></i> Data Barang
            </a>
            <a href="index.php?page=tambah_penerimaan" class="btn btn-primary fw-semibold">
                <i class="fa-solid fa-plus me-1"></i> + Buat Penerimaan Baru
            </a>
        </div>
    </div>

    <!-- TABEL PENERIMAAN -->
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No. Penerimaan</th>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Supplier</th>
                            <th>Gudang Tujuan</th>
                            <th>Total Barang</th>
                            <th>Total Biaya</th>
                            <th class="text-center">Status</th>
                            <th>Petugas</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-primary">
                                        <?= htmlspecialchars($row['nomor_penerimaan']); ?>
                                    </td>
                                    <td class="text-muted small">
                                        <?= date('d/m/Y', strtotime($row['tgl_penerimaan'])); ?>
                                    </td>
                                    <td class="fw-bold text-dark">
                                        <?= htmlspecialchars($row['nama_barang'] ?? 'Semua Barang PO'); ?>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($row['nama_supplier'] ?? '-'); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <?= htmlspecialchars($row['nama_gudang'] ?? 'Gudang Utama'); ?>
                                        </span>
                                    </td>
                                    <td class="fw-bold">
                                        <?= number_format($row['total_barang']); ?> unit
                                    </td>
                                    <td class="text-success fw-bold">
                                        Rp <?= number_format($row['total_biaya'], 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-center">
                                        <?php 
                                        $status = strtolower($row['status'] ?? 'selesai');
                                        if ($status == 'selesai' || empty($status)) {
                                            echo '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Selesai</span>';
                                        } else {
                                            echo '<span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">' . ucfirst($status) . '</span>';
                                        }
                                        ?>
                                    </td>
                                    <td class="text-muted small">
                                        <?= htmlspecialchars($row['petugas'] ?? 'Admin System'); ?>
                                    </td>
                                    
                                    <!-- TOMBOL EDIT & HAPUS -->
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?page=edit_penerimaan&id=<?= $row['id_penerimaan']; ?>" 
                                               class="btn btn-outline-warning btn-sm" title="Edit Data">
                                                <i class="fa-solid fa-pen-to-square"></i> Edit
                                            </a>
                                            <a href="index.php?page=penerimaan&action=delete&id=<?= $row['id_penerimaan']; ?>" 
                                               class="btn btn-outline-danger btn-sm" 
                                               onclick="return confirm('Apakah Anda yakin ingin menghapus data penerimaan <?= $row['nomor_penerimaan']; ?> ini?');"
                                               title="Hapus Data">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">Belum ada transaksi penerimaan barang.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>