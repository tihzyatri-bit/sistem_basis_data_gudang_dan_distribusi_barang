<?php
if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tangkap data sesuai kolom tbl_barang di phpMyAdmin
    $id_kategori   = intval($_POST['id_kategori'] ?? 1);
    $kode_barang   = mysqli_real_escape_string($koneksi, $_POST['kode_barang'] ?? '');
    $nama_barang   = mysqli_real_escape_string($koneksi, $_POST['nama_barang'] ?? '');
    $deskripsi     = mysqli_real_escape_string($koneksi, $_POST['deskripsi'] ?? '');
    $satuan        = mysqli_real_escape_string($koneksi, $_POST['satuan'] ?? 'pcs');
    $harga_beli    = floatval($_POST['harga_beli'] ?? 0);
    $harga_jual    = floatval($_POST['harga_jual'] ?? 0);
    $berat_satuan  = floatval($_POST['berat_satuan'] ?? 0);
    $volume_satuan = floatval($_POST['volume_satuan'] ?? 0);

    // Query INSERT persis dengan struktur tabel Anda
    $query = "INSERT INTO tbl_barang 
              (id_kategori, kode_barang, nama_barang, deskripsi, satuan, harga_beli, harga_jual, berat_satuan, volume_satuan) 
              VALUES 
              ('$id_kategori', '$kode_barang', '$nama_barang', '$deskripsi', '$satuan', '$harga_beli', '$harga_jual', '$berat_satuan', '$volume_satuan')";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Barang $nama_barang berhasil ditambahkan!');
                window.location.href='index.php?page=data_barang';
              </script>";
    } else {
        echo "<div style='padding:20px; color:red; font-family:sans-serif;'>
                <h3>Gagal Menyimpan Barang!</h3>
                <p>Error MySQL: " . mysqli_error($koneksi) . "</p>
                <a href='index.php?page=tambah_barang'>Kembali ke Form</a>
              </div>";
    }
} else {
    header("Location: index.php?page=data_barang");
    exit();
}
?>