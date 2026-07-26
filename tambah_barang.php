<?php
// Pastikan koneksi aman
if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-0">Tambah Data Barang</h4>
            <p class="text-muted small mb-0">Lengkapi formulir master barang baru beserta stok awalnya.</p>
        </div>
        <a href="index.php?page=data_barang" class="btn btn-outline-secondary rounded-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-4">
            <form action="proses_tambah_barang.php" method="POST">
                
                <!-- Baris 1: Kode, Nama, Kategori -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                      <label class="form-label fw-semibold">Kode Barang</label>
                         <!-- Hapus tulisan readonly dan ganti value-nya menjadi kosong atau sesuai keinginan -->
                       <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: BRG-001" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Lampu LED 10W" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Kategori</label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <?php
                            $q_kat = mysqli_query($koneksi, "SELECT * FROM tbl_kategori_barang");
                            if ($q_kat && mysqli_num_rows($q_kat) > 0) {
                                while ($kat = mysqli_fetch_assoc($q_kat)) {
                                    echo '<option value="'.$kat['id_kategori'].'">'.$kat['nama_kategori'].'</option>';
                                }
                            } else {
                                echo '<option value="1">Umum / Elektronik</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <!-- Baris 2: Satuan, Harga Beli, Harga Jual -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Satuan</label>
                        <input type="text" name="satuan" class="form-control" placeholder="pcs / botol / unit" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga Beli (Rp)</label>
                        <input type="number" name="harga_beli" class="form-control" placeholder="0" min="0" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga Jual (Rp)</label>
                        <input type="number" name="harga_jual" class="form-control" placeholder="0" min="0" required>
                    </div>
                </div>

                <!-- Baris 3: STOK AWAL, Berat, Volume -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-danger">Stok Awal</label>
                        <input type="number" name="stok" class="form-control border-danger" placeholder="0" min="0" required>
                        <small class="text-muted">Jumlah stok awal barang masuk.</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Berat Satuan (kg)</label>
                        <input type="number" step="0.01" name="berat" class="form-control" placeholder="0.10" value="0">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Volume Satuan</label>
                        <input type="number" step="0.01" name="volume" class="form-control" placeholder="0.00" value="0">
                    </div>
                </div>

                <!-- Baris 4: Deskripsi -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Deskripsi Barang</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Catatan/deskripsi singkat barang..."></textarea>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php?page=data_barang" class="btn btn-light px-4">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Barang
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>