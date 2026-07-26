<?php
session_start();
if (!isset($koneksi) || !$koneksi) {
    if (file_exists('koneksi.php')) {
        include_once 'koneksi.php';
    }
}

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    // Hapus data barang berdasarkan ID
    $query = "DELETE FROM tbl_barang WHERE id_barang = '$id'";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>
                alert('Data barang berhasil dihapus!');
                window.location.href='index.php?page=data_barang';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');
                window.location.href='index.php?page=data_barang';
              </script>";
    }
} else {
    header("Location: index.php?page=data_barang");
    exit();
}
?>