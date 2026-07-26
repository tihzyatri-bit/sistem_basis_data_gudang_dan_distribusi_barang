<?php
session_start();

if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_transfer  = mysqli_real_escape_string($koneksi, $_POST['nomor_transfer'] ?? '');
    $tgl_transfer    = $_POST['tgl_transfer'] ?? date('Y-m-d');
    $id_gudang_asal   = !empty($_POST['id_gudang_asal']) ? intval($_POST['id_gudang_asal']) : NULL;
    $id_gudang_tujuan = !empty($_POST['id_gudang_tujuan']) ? intval($_POST['id_gudang_tujuan']) : NULL;
    $catatan         = mysqli_real_escape_string($koneksi, $_POST['catatan'] ?? '');

    // Cari ID Pengguna
    $id_pengguna = $_SESSION['id_pengguna'] ?? $_SESSION['id_user'] ?? $_SESSION['user_id'] ?? null;
    if (empty($id_pengguna)) {
        $q_user = mysqli_query($koneksi, "SELECT id_pengguna FROM tbl_pengguna LIMIT 1");
        if ($q_user && mysqli_num_rows($q_user) > 0) {
            $row_user = mysqli_fetch_assoc($q_user);
            $id_pengguna = $row_user['id_pengguna'];
        } else {
            $id_pengguna = 1;
        }
    }

    // Insert ke database
    $query = "INSERT INTO tbl_transfer_gudang (nomor_transfer, tgl_transfer, id_gudang_asal, id_gudang_tujuan, id_pengguna, catatan) 
              VALUES ('$nomor_transfer', '$tgl_transfer', '$id_gudang_asal', '$id_gudang_tujuan', '$id_pengguna', '$catatan')";

    if (mysqli_query($koneksi, $query)) {
        
        // --- CATAT KE MUTASI STOK ---
        // Mutasi Transfer Keluar dari Gudang Asal
        $q_mutasi_asal = "INSERT INTO tbl_mutasi_stok 
                          (id_barang, id_gudang, tipe_mutasi, jumlah, stok_sebelum, stok_sesudah, referensi_tipe, referensi_id, keterangan) 
                          VALUES 
                          ('$id_barang', '$id_gudang_asal', 'pengiriman', '$jumlah', 0, 0, 'transfer', '$nomor_transfer', 'Transfer Keluar Ke Gudang Tujuan')";
        mysqli_query($koneksi, $q_mutasi_asal);

        // Mutasi Transfer Masuk ke Gudang Tujuan
        $q_mutasi_tujuan = "INSERT INTO tbl_mutasi_stok 
                            (id_barang, id_gudang, tipe_mutasi, jumlah, stok_sebelum, stok_sesudah, referensi_tipe, referensi_id, keterangan) 
                            VALUES 
                            ('$id_barang', '$id_gudang_tujuan', 'penerimaan', '$jumlah', 0, 0, 'transfer', '$nomor_transfer', 'Transfer Masuk Dari Gudang Asal')";
        mysqli_query($koneksi, $q_mutasi_tujuan);
        // ----------------------------

        echo "<script>
                alert('Transfer gudang $nomor_transfer berhasil disimpan!');
                window.location.href='index.php?page=transfer';
              </script>";
    
    } else {
        echo "Gagal Simpan: " . mysqli_error($koneksi);
    }
} else {
    header("Location: index.php?page=transfer");
    exit();
}
?>