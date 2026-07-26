<?php
if (!isset($koneksi)) {
    include_once 'koneksi.php';
}

// Menghasilkan nomor pengiriman otomatis
$q_max = mysqli_query($koneksi, "SELECT MAX(id_pengiriman) AS max_id FROM tbl_pengiriman");
$row_max = mysqli_fetch_assoc($q_max);
$next_id = ($row_max['max_id'] ?? 0) + 1;
$nomor_otomatis = "OUT-" . str_pad($next_id, 3, '0', STR_PAD_LEFT);
?>

<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Tambah Pengiriman Barang Keluar</h6>
                <form action="proses_tambah_pengiriman.php" method="POST">
                    
                    <!-- Nomor Pengiriman -->
                    <div class="mb-3">
                        <label class="form-label">No. Pengiriman</label>
                        <input type="text" name="nomor_pengiriman" class="form-control" value="<?= $nomor_otomatis; ?>" required>
                    </div>

                    <!-- Tanggal Pengiriman -->
                    <div class="mb-3">
                        <label class="form-label">Tanggal Pengiriman</label>
                        <input type="date" name="tgl_pengiriman" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                    </div>

                    <!-- Customer -->
                    <div class="mb-3">
                        <label class="form-label">Tujuan / Customer</label>
                        <select name="id_customer" class="form-select" required>
                            <option value="">-- Pilih Customer --</option>
                            <?php
                            $q_cust = mysqli_query($koneksi, "SELECT * FROM tbl_customer ORDER BY nama_customer ASC");
                            while ($c = mysqli_fetch_assoc($q_cust)) {
                                echo "<option value='" . $c['id_customer'] . "'>" . $c['nama_customer'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Pilih Barang -->
                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <select name="id_barang" class="form-select" required>
                            <option value="">-- Pilih Barang --</option>
                            <?php
                            $q_brg = mysqli_query($koneksi, "SELECT * FROM tbl_barang ORDER BY nama_barang ASC");
                            while ($b = mysqli_fetch_assoc($q_brg)) {
                                echo "<option value='" . $b['id_barang'] . "'>" . $b['nama_barang'] . " (Stok: " . $b['stok'] . ")</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Jumlah Kirim -->
                    <div class="mb-3">
                        <label class="form-label">Jumlah Kirim</label>
                        <input type="number" name="jumlah" class="form-control" min="1" placeholder="Masukkan jumlah barang" required>
                    </div>

                    <!-- Gudang (Opsional) -->
                    <div class="mb-3">
                        <label class="form-label">Gudang</label>
                        <select name="id_gudang" class="form-select">
                            <option value="">-- Pilih Gudang (Default: Utama) --</option>
                            <?php
                            $q_gdg = mysqli_query($koneksi, "SELECT * FROM tbl_gudang ORDER BY nama_gudang ASC");
                            while ($g = mysqli_fetch_assoc($q_gdg)) {
                                echo "<option value='" . $g['id_gudang'] . "'>" . $g['nama_gudang'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Catatan / Keterangan -->
                    <div class="mb-3">
                        <label class="form-label">Keterangan / Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Contoh: Pindahkan ke gudang selanjutnya"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Pengiriman</button>
                    <a href="index.php?page=pengiriman" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>