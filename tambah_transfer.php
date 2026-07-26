<?php
if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}

// Auto generate No. Transfer
$no_transfer = "TRF-" . date('Ymd') . "-" . rand(100, 999);
?>

<div class="container-fluid px-0">
    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">Tambah Transfer Gudang</h4>
            <p class="text-muted small mb-0">Input pemindahan barang antar lokasi gudang.</p>
        </div>
        <a href="index.php?page=transfer" class="btn btn-outline-secondary rounded-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- FORM INPUT -->
    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="proses_tambah_transfer.php" method="POST">
                
                <!-- BARIS 1: NO TRANSFER & TANGGAL -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">No. Transfer</label>
                        <input type="text" name="nomor_transfer" class="form-control bg-light fw-bold text-info" value="<?= $no_transfer; ?>" readonly required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Transfer</label>
                        <input type="date" name="tgl_transfer" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>
                </div>

                <!-- BARIS 2: GUDANG ASAL & GUDANG TUJUAN -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Gudang Asal</label>
                        <select name="id_gudang_asal" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Gudang Asal --</option>
                            <?php
                            if (isset($koneksi) && $koneksi) {
                                $q_gudang = @mysqli_query($koneksi, "SELECT * FROM tbl_gudang");
                                while ($gudang = mysqli_fetch_assoc($q_gudang)) {
                                    echo "<option value='{$gudang['id_gudang']}'>{$gudang['nama_gudang']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Gudang Tujuan</label>
                        <select name="id_gudang_tujuan" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Gudang Tujuan --</option>
                            <?php
                            if (isset($koneksi) && $koneksi) {
                                $q_gudang2 = @mysqli_query($koneksi, "SELECT * FROM tbl_gudang");
                                while ($gudang2 = mysqli_fetch_assoc($q_gudang2)) {
                                    echo "<option value='{$gudang2['id_gudang']}'>{$gudang2['nama_gudang']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <!-- BARIS 3: KETERANGAN -->
                <div class="row g-3 mb-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Keterangan / Catatan</label>
                        <input type="text" name="catatan" class="form-control" placeholder="Contoh: Pemindahan stok untuk pemerataan barang">
                    </div>
                </div>

                <!-- TOMBOL SIMPAN -->
                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="index.php?page=transfer" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-info text-white fw-semibold px-4 shadow-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Transfer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>