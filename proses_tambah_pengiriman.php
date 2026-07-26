<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($koneksi)) {
    include_once 'koneksi.php';
}

$nomor_pengiriman = trim($_POST['nomor_pengiriman'] ?? '');
$tgl_pengiriman   = $_POST['tgl_pengiriman'] ?? date('Y-m-d');
$id_customer      = !empty($_POST['id_customer']) ? $_POST['id_customer'] : NULL;
$id_gudang        = !empty($_POST['id_gudang']) ? $_POST['id_gudang'] : NULL;
$id_pengguna      = !empty($_POST['id_pengguna']) ? $_POST['id_pengguna'] : 1;
$id_barang        = $_POST['id_barang'] ?? NULL;
$jumlah           = $_POST['jumlah'] ?? $_POST['jumlah_kirim'] ?? 0;

try {
    // PHP sekarang HANYA MEMANGGIL Stored Procedure `sp_tambah_pengiriman`
    $stmt = $koneksi->prepare("CALL sp_tambah_pengiriman(?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siiiisi", $nomor_pengiriman, $id_customer, $id_gudang, $id_pengguna, $tgl_pengiriman, $id_barang, $jumlah);
    
    if ($stmt->execute()) {
        header("Location: index.php?page=pengiriman");
        exit();
    } else {
        echo "Gagal: " . $stmt->error;
    }
} catch (Exception $e) {
    echo "<div style='color:red; padding:20px; font-family:sans-serif;'>";
    echo "<h3>Gagal Memproses Transaksi!</h3>";
    echo "<p>Pesan Error Database: <strong>" . $e->getMessage() . "</strong></p>";
    echo "<a href='javascript:history.back()'>Kembali ke Form</a>";
    echo "</div>";
}
?>