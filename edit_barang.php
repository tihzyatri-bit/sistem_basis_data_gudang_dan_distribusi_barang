<?php
// Pastikan koneksi database tersedia
if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}

// 1. Ambil ID Barang dari GET (URL) atau POST (Form)
$id_barang = intval($_REQUEST['id'] ?? 0);

if ($id_barang <= 0) {
    echo "<script>alert('ID Barang tidak valid!'); window.location.href='index.php?page=data_barang';</script>";
    exit();
}

// 2. PROSES UPDATE SAAT FORM DI-SUBMIT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $kode_barang = mysqli_real_escape_string($koneksi, $_POST['kode_barang'] ?? '');
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang'] ?? '');
    $satuan      = mysqli_real_escape_string($koneksi, $_POST['satuan'] ?? 'pcs');
    $harga_beli  = floatval($_POST['harga_beli'] ?? 0);
    $harga_jual  = floatval($_POST['harga_jual'] ?? 0);

    $query_update = "UPDATE tbl_barang SET 
                        kode_barang = '$kode_barang',
                        nama_barang = '$nama_barang',
                        satuan      = '$satuan',
                        harga_beli  = '$harga_beli',
                        harga_jual  = '$harga_jual'
                     WHERE id_barang = '$id_barang'";

    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>
                alert('Berhasil merubah data barang!');
                window.location.href='index.php?page=data_barang';
              </script>";
        exit();
    } else {
        echo "<div class='alert alert-danger'>Error MySQL: " . mysqli_error($koneksi) . "</div>";
    }
}

// 3. Ambil data barang untuk diisikan ke Form
$query_get = "SELECT * FROM tbl_barang WHERE id_barang = '$id_barang'";
$result_get = mysqli_query($koneksi, $query_get);
$barang = mysqli_fetch_assoc($result_get);

if (!$barang) {
    echo "<script>alert('Data barang tidak ditemukan!'); window.location.href='index.php?page=data_barang';</script>";
    exit();
}
?>

<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Edit Data Barang</h4>
            <p class="text-muted small mb-0">Ubah informasi detail barang inventaris.</p>
        </div>
        <a href="index.php?page=data_barang" class="btn btn-outline-secondary btn-sm">
            ← Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-body p-4">
            <!-- Action dikosongkan ("") agar form mengirim data ke dirinya sendiri -->
            <form action="" method="POST">
                <!-- Hidden Input untuk menyimpan ID Barang -->
                <input type="hidden" name="id" value="<?= $id_barang; ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kode Barang</label>
                        <input type="text" name="kode_barang" class="form-control" 
                               value="<?= htmlspecialchars($barang['kode_barang'] ?? ''); ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" 
                               value="<?= htmlspecialchars($barang['nama_barang'] ?? ''); ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Satuan</label>
                        <input type="text" name="satuan" class="form-control" 
                               value="<?= htmlspecialchars($barang['satuan'] ?? 'pcs'); ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga Beli (Rp)</label>
                        <input type="number" step="any" name="harga_beli" class="form-control" 
                               value="<?= $barang['harga_beli'] ?? 0; ?>" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga Jual (Rp)</label>
                        <input type="number" step="any" name="harga_jual" class="form-control" 
                               value="<?= $barang['harga_jual'] ?? 0; ?>" required>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <a href="index.php?page=data_barang" class="btn btn-light border me-2">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>