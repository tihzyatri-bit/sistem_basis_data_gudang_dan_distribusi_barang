<?php
if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}

// 1. AMBIL DATA PENERIMAAN BERDASARKAN ID
$id_edit = intval($_GET['id'] ?? 0);
$q_penerimaan = mysqli_query($koneksi, "SELECT * FROM tbl_penerimaan WHERE id_penerimaan = '$id_edit'");

if (!$q_penerimaan || mysqli_num_rows($q_penerimaan) == 0) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='index.php?page=penerimaan';</script>";
    exit();
}

$data = mysqli_fetch_assoc($q_penerimaan);

// 2. PROSES UPDATE DATA SAAT FORM DISIMPAN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_po       = mysqli_real_escape_string($koneksi, $_POST['nomor_po'] ?? '');
    $tgl_penerimaan = $_POST['tgl_penerimaan'] ?? date('Y-m-d');
    $id_supplier    = !empty($_POST['id_supplier']) ? intval($_POST['id_supplier']) : "NULL";
    $id_gudang      = !empty($_POST['id_gudang']) ? intval($_POST['id_gudang']) : "NULL";
    $id_barang      = !empty($_POST['id_barang']) ? intval($_POST['id_barang']) : "NULL";
    $total_barang   = intval($_POST['total_barang'] ?? 1);
    $total_biaya    = floatval($_POST['total_biaya'] ?? 0);
    $status         = mysqli_real_escape_string($koneksi, $_POST['status'] ?? 'Selesai');
    $catatan        = mysqli_real_escape_string($koneksi, $_POST['catatan'] ?? '');

    $q_update = "UPDATE tbl_penerimaan SET 
                    nomor_po = '$nomor_po',
                    tgl_penerimaan = '$tgl_penerimaan',
                    id_supplier = $id_supplier,
                    id_gudang = $id_gudang,
                    id_barang = $id_barang,
                    total_barang = '$total_barang',
                    total_biaya = '$total_biaya',
                    status = '$status',
                    catatan = '$catatan'
                 WHERE id_penerimaan = '$id_edit'";

    if (mysqli_query($koneksi, $q_update)) {
        echo "<script>
                alert('Data penerimaan berhasil diperbarui!');
                window.location.href='index.php?page=penerimaan';
              </script>";
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Edit Penerimaan Barang Masuk</h4>
            <p class="text-muted small mb-0">Ubah data transaksi <?= htmlspecialchars($data['nomor_penerimaan']); ?></p>
        </div>
        <a href="index.php?page=penerimaan" class="btn btn-outline-secondary btn-sm">
            ← Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-body p-4">
            <form action="" method="POST">
                
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Nomor Penerimaan</label>
                        <input type="text" class="form-control bg-light fw-bold" value="<?= htmlspecialchars($data['nomor_penerimaan']); ?>" readonly>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Nomor PO</label>
                        <input type="text" name="nomor_po" class="form-control" value="<?= htmlspecialchars($data['nomor_po']); ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Tanggal Penerimaan</label>
                        <input type="date" name="tgl_penerimaan" class="form-control" value="<?= $data['tgl_penerimaan']; ?>" required>
                    </div>

                    <!-- Pilih Barang -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Barang</label>
                        <select name="id_barang" id="id_barang" class="form-select" onchange="hitungTotal()">
                            <option value="" data-harga="0">-- Pilih Barang --</option>
                            <?php
                            $q_barang = mysqli_query($koneksi, "SELECT * FROM tbl_barang ORDER BY nama_barang ASC");
                            while ($b = mysqli_fetch_assoc($q_barang)) {
                                $selected = ($b['id_barang'] == $data['id_barang']) ? 'selected' : '';
                                echo "<option value='{$b['id_barang']}' data-harga='{$b['harga_beli']}' {$selected}>" 
                                     . htmlspecialchars($b['nama_barang']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Pilih Supplier -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Supplier</label>
                        <select name="id_supplier" class="form-select">
                            <option value="">-- Pilih Supplier --</option>
                            <?php
                            $q_supplier = mysqli_query($koneksi, "SELECT * FROM tbl_supplier ORDER BY nama_supplier ASC");
                            while ($s = mysqli_fetch_assoc($q_supplier)) {
                                $selected = ($s['id_supplier'] == $data['id_supplier']) ? 'selected' : '';
                                echo "<option value='{$s['id_supplier']}' {$selected}>" . htmlspecialchars($s['nama_supplier']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Gudang Tujuan -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Gudang Tujuan</label>
                        <select name="id_gudang" class="form-select">
                            <?php
                            $q_gudang = mysqli_query($koneksi, "SELECT * FROM tbl_gudang ORDER BY nama_gudang ASC");
                            while ($g = mysqli_fetch_assoc($q_gudang)) {
                                $selected = ($g['id_gudang'] == $data['id_gudang']) ? 'selected' : '';
                                echo "<option value='{$g['id_gudang']}' {$selected}>" . htmlspecialchars($g['nama_gudang']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Total Barang -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Jumlah Masuk (Qty)</label>
                        <input type="number" name="total_barang" id="total_barang" class="form-control" value="<?= $data['total_barang']; ?>" oninput="hitungTotal()" required>
                    </div>

                    <!-- Total Biaya -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Total Biaya (Rp)</label>
                        <input type="number" step="any" name="total_biaya" id="total_biaya" class="form-control bg-light fw-bold text-success" value="<?= $data['total_biaya']; ?>" readonly>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Status</label>
                        <select name="status" class="form-select">
                            <option value="Selesai" <?= ($data['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                            <option value="Pending" <?= ($data['status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                        </select>
                    </div>

                    <!-- Catatan -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Catatan</label>
                        <input type="text" name="catatan" class="form-control" value="<?= htmlspecialchars($data['catatan'] ?? ''); ?>">
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <a href="index.php?page=penerimaan" class="btn btn-light border me-2">Batal</a>
                    <button type="submit" class="btn btn-warning px-4 fw-semibold">
                        <i class="fa-solid fa-pen-to-square me-1"></i> Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function hitungTotal() {
    const selectBarang = document.getElementById('id_barang');
    const inputQty = document.getElementById('total_barang');
    const inputTotalBiaya = document.getElementById('total_biaya');

    const selectedOption = selectBarang.options[selectBarang.selectedIndex];
    const hargaBeli = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
    const qty = parseFloat(inputQty.value) || 0;

    inputTotalBiaya.value = hargaBeli * qty;
}
</script>