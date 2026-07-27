<?php
session_start();
// Jika belum login, tendang kembali ke halaman login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != 'login') {
    header("Location: login.php");
    exit;
}

include 'koneksi.php'; // Sesuaikan nama file koneksimu
// Ambil parameter page dari URL, jika tidak ada set default ke 'dasboard'
$page = isset($_GET['page']) ? $_GET['page'] : 'dasboard';
// Jika di koneksi.php variabelnya bernama $koneksi
if (isset($koneksi)) {
    $conn = $koneksi;
}

// 1. Total Jenis Barang
$total_barang = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) FROM tbl_barang"))[0];

// 2. Ambil Riwayat Mutasi Stok
$query_log = mysqli_query($conn, "
    SELECT m.*, b.nama_barang, g.nama_gudang 
    FROM tbl_mutasi_stok m
    JOIN tbl_barang b ON m.id_barang = b.id_barang
    JOIN tbl_gudang g ON m.id_gudang = g.id_gudang
    ORDER BY m.tanggal_mutasi DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- NAVBAR UTAMA -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="index.php?page=dasboard">
                <i class="fa-solid fa-warehouse me-2 text-warning"></i>SISTEM MANAJEMEN GUDANG
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'dasboard') ? 'active fw-bold text-warning' : ''; ?>" href="index.php?page=dasboard">
                            <i class="fa-solid fa-gauge me-1"></i> Dasboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (in_array($page, ['barang', 'data_barang', 'tambah_barang', 'edit_barang'])) ? 'active fw-bold text-warning' : ''; ?>" href="index.php?page=barang">
                            <i class="fa-solid fa-boxes-stacked me-1"></i> Data Barang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (in_array($page, ['penerimaan', 'tambah_penerimaan', 'edit_penerimaan'])) ? 'active fw-bold text-warning' : ''; ?>" href="index.php?page=penerimaan">
                            <i class="fa-solid fa-truck-ramp-box me-1"></i> Barang Masuk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (in_array($page, ['pengiriman', 'tambah_pengiriman'])) ? 'active fw-bold text-warning' : ''; ?>" href="index.php?page=pengiriman">
                            <i class="fa-solid fa-paper-plane me-1"></i> Barang Keluar
                        </a>

                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (in_array($page, ['transfer', 'tambah_transfer'])) ? 'active fw-bold text-warning' : ''; ?>" href="index.php?page=transfer">
                            <i class="fa-solid fa-arrow-right-arrow-left me-1"></i> Transfer Gudang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'mutasi') ? 'active fw-bold text-warning' : ''; ?>" href="index.php?page=mutasi">
                            <i class="fa-solid fa-clock-rotate-left me-1"></i> Riwayat Mutasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'admin_log') ? 'active fw-bold text-warning' : ''; ?>" href="index.php?page=admin_log">
                            <i class="fa-solid fa-shield-halved me-1"></i> Audit Log
                        </a>
                    </li>
                </ul>
            <a href="logout.php" class="btn btn-danger btn-sm">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- KONTEN UTAMA HALAMAN -->
    <div class="container-fluid p-4">
        <?php
        switch ($page) {
            case 'barang':
            case 'data_barang':
                if (file_exists('data_barang.php')) include 'data_barang.php';
                elseif (file_exists('barang.php')) include 'barang.php';
                break;

            case 'tambah_barang':
                if (file_exists('tambah_barang.php')) include 'tambah_barang.php';
                break;

            case 'edit_barang':
                if (file_exists('edit_barang.php')) include 'edit_barang.php';
                break;   

            case 'penerimaan':
                if (file_exists('penerimaan_barang.php')) include 'penerimaan_barang.php';
                break;

            case 'tambah_penerimaan':
                if (file_exists('tambah_penerimaan.php')) include 'tambah_penerimaan.php';
                break;

            case 'edit_penerimaan':
                if (file_exists('edit_penerimaan.php')) include 'edit_penerimaan.php';
                break;

            case 'pengiriman':
                if (file_exists('pengiriman_barang.php')) include 'pengiriman_barang.php';
                break;

            case 'tambah_pengiriman':
                if (file_exists('tambah_pengiriman.php')) include 'tambah_pengiriman.php';
                break;

            case 'transfer':
                if (file_exists('transfer_gudang.php')) include 'transfer_gudang.php';
                break;

            case 'tambah_transfer':
                if (file_exists('tambah_transfer.php')) include 'tambah_transfer.php';
                break;

            case 'mutasi':
                if (file_exists('mutasi_stok.php')) include 'mutasi_stok.php';
                break;

            case 'admin':
            case 'admin_log':
                    include 'admin.php';
                break;
                
            case 'dasboard':
            default:
              if (file_exists('dasboard.php')) {
                    include 'dasboard.php';
                }
                break;
        }
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>