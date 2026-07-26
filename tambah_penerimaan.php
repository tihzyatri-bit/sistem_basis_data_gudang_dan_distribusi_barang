<?php
if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}
// BUAT VARIABEL NOMOR PENERIMAAN
$no_penerimaan_auto = 'RCV-' . date('Ymd') . '-' . rand(100, 999);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. TANGKAP DATA FORM
    $nomor_penerimaan = mysqli_real_escape_string($koneksi, $_POST['nomor_penerimaan'] ?? '');
    $nomor_po         = mysqli_real_escape_string($koneksi, $_POST['nomor_po'] ?? '');
    $tgl_penerimaan   = $_POST['tgl_penerimaan'] ?? date('Y-m-d');
    
    $id_barang        = intval($_POST['id_barang'] ?? 0);
    $id_supplier      = intval($_POST['id_supplier'] ?? 0);
    $id_gudang        = intval($_POST['id_gudang'] ?? 0);
    $total_barang     = intval($_POST['total_barang'] ?? 1);
    
    $status           = mysqli_real_escape_string($koneksi, $_POST['status'] ?? 'Selesai');
    $catatan          = mysqli_real_escape_string($koneksi, $_POST['catatan'] ?? '');

    // 2. AMBIL HARGA BELI DARI TBL_BARANG SECARA OTOMATIS BERDASARKAN ID_BARANG
    $harga_beli = 0;
    if ($id_barang > 0) {
        $q_barang = mysqli_query($koneksi, "SELECT harga_beli FROM tbl_barang WHERE id_barang = '$id_barang'");
        if ($q_barang && mysqli_num_rows($q_barang) > 0) {
            $b = mysqli_fetch_assoc($q_barang);
            $harga_beli = floatval($b['harga_beli']);
        }
    }

    // 3. HITUNG TOTAL BIAYA (HARGA BELI x JUMLAH UNIT)
    $total_biaya = $harga_beli * $total_barang;

    // 4. SIMPAN KE TABLE PENERIMAAN
    $query = "INSERT INTO tbl_penerimaan 
              (nomor_penerimaan, nomor_po, tgl_penerimaan, id_barang, id_supplier, id_gudang, total_barang, total_biaya, status, catatan) 
              VALUES 
              ('$nomor_penerimaan', '$nomor_po', '$tgl_penerimaan', " . ($id_barang ? "'$id_barang'" : "NULL") . ", " . ($id_supplier ? "'$id_supplier'" : "NULL") . ", " . ($id_gudang ? "'$id_gudang'" : "NULL") . ", '$total_barang', '$total_biaya', '$status', '$catatan')";

    if (mysqli_query($koneksi, $query)) {
        
        // 5. UPDATE STOK BARANG OTOMATIS BERDAPATKAN JUMLAH MASUK
        if (strtolower($status) === 'selesai' && $id_barang > 0) {
            mysqli_query($koneksi, "UPDATE tbl_barang SET stok = stok + $total_barang WHERE id_barang = '$id_barang'");
        }

        echo "<script>
                alert('Berhasil! Total biaya terhitung otomatis: Rp " . number_format($total_biaya, 0, ',', '.') . "');
                window.location.href='index.php?page=penerimaan';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menyimpan: " . mysqli_error($koneksi) . "');
                window.location.href='index.php?page=tambah_penerimaan';
              </script>";
    }
}
?>

<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Form Penerimaan Barang Masuk</h4>
            <p class="text-muted small mb-0">Input penerimaan stok baru dari supplier.</p>
        </div>
        <a href="index.php?page=penerimaan" class="btn btn-outline-secondary btn-sm">
            ← Kembali ke Daftar
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-body p-4">
            <form action="proses_tambah_penerimaan.php" method="POST">
                
                <!-- HEADER TRANSAKSI -->
                <div class="form-section-title mb-3 fw-bold text-primary">
                    <i class="fa-solid fa-file-invoice me-2"></i>Header Transaksi
                </div>
                
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Nomor Penerimaan</label>
                        <input type="text" name="nomor_penerimaan" class="form-control bg-light fw-bold" value="<?= $no_penerimaan_auto; ?>" readonly required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Nomor PO (Purchase Order)</label>
                        <input type="text" name="nomor_po" class="form-control" placeholder="Contoh: PO-2026-001">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Tanggal Penerimaan</label>
                        <input type="date" name="tgl_penerimaan" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <hr class="my-4 text-muted">

                <!-- DETAIL BARANG & LOKASI -->
                <div class="form-section-title mb-3 fw-bold text-primary">
                    <i class="fa-solid fa-boxes-stacked me-2"></i>Detail Barang & Tujuan
                </div>

                <div class="row g-3 mb-4">
                    <!-- DROPDOWN BARANG DENGAN DATA HARGA -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Pilih Barang <span class="text-danger">*</span></label>
                        <select name="id_barang" id="id_barang" class="form-select" onchange="hitungTotal()" required>
                            <option value="" data-harga="0">-- Pilih Barang Dari Inventaris --</option>
                            <?php
                            $q_barang = mysqli_query($koneksi, "SELECT * FROM tbl_barang ORDER BY nama_barang ASC");
                            if ($q_barang && mysqli_num_rows($q_barang) > 0) {
                                while ($b = mysqli_fetch_assoc($q_barang)) {
                                    $harga = $b['harga_beli'] ?? 0;
                                    echo "<option value='" . $b['id_barang'] . "' data-harga='" . $harga . "'>" 
                                         . htmlspecialchars($b['kode_barang']) . " - " . htmlspecialchars($b['nama_barang']) 
                                         . " (Harga: Rp " . number_format($harga, 0, ',', '.') . ")</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Supplier -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Supplier <span class="text-danger">*</span></label>
                        <select name="id_supplier" class="form-select" required>
                            <option value="">-- Pilih Supplier --</option>
                            <?php
                            $q_supplier = mysqli_query($koneksi, "SELECT * FROM tbl_supplier ORDER BY nama_supplier ASC");
                            if ($q_supplier && mysqli_num_rows($q_supplier) > 0) {
                                while ($s = mysqli_fetch_assoc($q_supplier)) {
                                    echo "<option value='" . $s['id_supplier'] . "'>" . htmlspecialchars($s['nama_supplier']) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Gudang Tujuan -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Gudang Tujuan <span class="text-danger">*</span></label>
                        <select name="id_gudang" class="form-select" required>
                            <option value="">-- Pilih Gudang --</option>
                            <?php
                            $q_gudang = mysqli_query($koneksi, "SELECT * FROM tbl_gudang ORDER BY nama_gudang ASC");
                            if ($q_gudang && mysqli_num_rows($q_gudang) > 0) {
                                while ($g = mysqli_fetch_assoc($q_gudang)) {
                                    echo "<option value='" . $g['id_gudang'] . "'>" . htmlspecialchars($g['nama_gudang']) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Jumlah Barang (Qty) -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Jumlah Masuk (Qty)</label>
                        <input type="number" name="total_barang" id="total_barang" class="form-control" min="1" value="1" oninput="hitungTotal()" required>
                    </div>

                    <!-- Total Biaya (Otomatis Terisi) -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Total Biaya (Rp)</label>
                        <input type="number" step="any" name="total_biaya" id="total_biaya" class="form-control bg-light fw-bold text-success" placeholder="0" readonly>
                    </div>

                    <!-- Status -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Status Penerimaan</label>
                        <select name="status" class="form-select">
                            <option value="Selesai" selected>Selesai (Stok Langsung Bertambah)</option>
                            <option value="Pending">Pending (Menunggu Verifikasi)</option>
                        </select>
                    </div>

                    <!-- Catatan -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Catatan / Keterangan</label>
                        <input type="text" name="catatan" class="form-control" placeholder="Keterangan tambahan (opsional)">
                    </div>
                </div>

                <!-- TOMBOL AKSI FORM -->
                <div class="mt-4 text-end">
                    <a href="index.php?page=penerimaan" class="btn btn-light border me-2">
                        Batal
                    </a>
                    
                    <!-- TOMBOL RESET / KOSONGKAN FORM -->
                    <button type="reset" class="btn btn-outline-danger me-2" onclick="return confirm('Apakah Anda yakin ingin mengosongkan isi form ini?');">
                        <i class="fa-solid fa-rotate-left me-1"></i> Reset Form
                    </button>

                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Penerimaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JAVASCRIPT UNTUK PERHITUNGAN OTOMATIS -->
<script>
function hitungTotal() {
    // 1. Ambil elemen dropdown barang dan input jumlah
    const selectBarang = document.getElementById('id_barang');
    const inputQty = document.getElementById('total_barang');
    const inputTotalBiaya = document.getElementById('total_biaya');

    // 2. Ambil harga beli dari attribute data-harga pada opsi barang yang dipilih
    const selectedOption = selectBarang.options[selectBarang.selectedIndex];
    const hargaBeli = parseFloat(selectedOption.getAttribute('data-harga')) || 0;

    // 3. Ambil jumlah Qty
    const qty = parseFloat(inputQty.value) || 0;

    // 4. Hitung Total Biaya
    const total = hargaBeli * qty;

    // 5. Masukkan hasil ke input Total Biaya
    inputTotalBiaya.value = total;
}
</script>