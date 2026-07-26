<?php
session_start();

if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Tangkap semua data dari form (termasuk id_barang)
    $nomor_penerimaan = mysqli_real_escape_string($koneksi, $_POST['nomor_penerimaan'] ?? '');
    $id_supplier      = !empty($_POST['id_supplier']) ? intval($_POST['id_supplier']) : NULL;
    $id_gudang        = !empty($_POST['id_gudang']) ? intval($_POST['id_gudang']) : NULL;
    $id_barang        = !empty($_POST['id_barang']) ? intval($_POST['id_barang']) : 0; // Fixed: Tangkap ID Barang di awal
    $nomor_po         = mysqli_real_escape_string($koneksi, $_POST['nomor_po'] ?? '');
    $tgl_penerimaan   = $_POST['tgl_penerimaan'] ?? date('Y-m-d');
    $jam_penerimaan   = date('H:i:s');
    $status           = mysqli_real_escape_string($koneksi, $_POST['status'] ?? 'Selesai');
    $total_barang     = intval($_POST['total_barang'] ?? 1);
    $total_biaya      = floatval($_POST['total_biaya'] ?? 0);
    $catatan          = mysqli_real_escape_string($koneksi, $_POST['catatan'] ?? '');

    // 2. Cari ID Pengguna/Petugas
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

    // 3. Insert ke tabel penerimaan
    $query = "INSERT INTO tbl_penerimaan 
              (nomor_penerimaan, id_supplier, id_gudang, id_barang, id_pengguna, nomor_po, tgl_penerimaan, jam_penerimaan, status, total_barang, total_biaya, catatan) 
              VALUES 
              ('$nomor_penerimaan', '$id_supplier', '$id_gudang', '$id_barang', '$id_pengguna', '$nomor_po', '$tgl_penerimaan', '$jam_penerimaan', '$status', '$total_barang', '$total_biaya', '$catatan')";

    if (mysqli_query($koneksi, $query)) {
        
        // 4. Update Stok Barang & Catat Mutasi jika id_barang valid
        if ($id_barang > 0) {
            $q_stok = mysqli_query($koneksi, "SELECT stok FROM tbl_barang WHERE id_barang = '$id_barang'");
            $stok_sebelum = 0;
            if ($q_stok && mysqli_num_rows($q_stok) > 0) {
                $row_stok = mysqli_fetch_assoc($q_stok);
                $stok_sebelum = intval($row_stok['stok'] ?? 0);
            }
            
            $stok_sesudah = $stok_sebelum + $total_barang;

            // Catat mutasi penerimaan
            $q_mutasi = "INSERT INTO tbl_mutasi_stok 
                         (id_barang, id_gudang, tipe_mutasi, jumlah, stok_sebelum, stok_sesudah, referensi_tipe, referensi_id, keterangan) 
                         VALUES 
                         ('$id_barang', '$id_gudang', 'penerimaan', '$total_barang', '$stok_sebelum', '$stok_sesudah', 'penerimaan', '$nomor_penerimaan', 'Penerimaan Barang Masuk No. $nomor_penerimaan')";
            mysqli_query($koneksi, $q_mutasi);

            // Update stok barang di master data
            mysqli_query($koneksi, "UPDATE tbl_barang SET stok = '$stok_sesudah' WHERE id_barang = '$id_barang'");
        }

        echo "<script>
                alert('Berhasil! Data penerimaan $nomor_penerimaan tersimpan.');
                window.location.href='index.php?page=penerimaan';
              </script>";
    } else {
        echo "<div style='padding:20px; color:red; font-family:sans-serif;'>
                <h3>Gagal Menyimpan ke Database!</h3>
                <p>Error MySQL: " . mysqli_error($koneksi) . "</p>
                <a href='index.php?page=tambah_penerimaan'>Kembali ke Form</a>
              </div>";
    }
} else {
    header("Location: index.php?page=penerimaan");
    exit();
}
?>