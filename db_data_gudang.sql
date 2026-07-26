-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Jul 2026 pada 15.24
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_data_gudang`
--

DELIMITER $$
--
-- Prosedur
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_update_stok_penerimaan` (IN `p_id_barang` INT, IN `p_id_gudang` INT, IN `p_jumlah` INT)   BEGIN
    DECLARE v_stok_sebelum INT;
    
    SELECT stok_tersedia INTO v_stok_sebelum
    FROM tbl_inventori
    WHERE id_barang = p_id_barang AND id_gudang = p_id_gudang;
    
    UPDATE tbl_inventori
    SET stok_tersedia = stok_tersedia + p_jumlah
    WHERE id_barang = p_id_barang AND id_gudang = p_id_gudang;
    
    INSERT INTO tbl_mutasi_stok 
    (id_barang, id_gudang, tipe_mutasi, jumlah, stok_sebelum, stok_sesudah, keterangan)
    VALUES 
    (p_id_barang, p_id_gudang, 'penerimaan', p_jumlah, v_stok_sebelum, v_stok_sebelum + p_jumlah, 'Update dari penerimaan');
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_update_stok_pengiriman` (IN `p_id_barang` INT, IN `p_id_gudang` INT, IN `p_jumlah` INT)   BEGIN
    DECLARE v_stok_sebelum INT;
    
    SELECT stok_tersedia INTO v_stok_sebelum
    FROM tbl_inventori
    WHERE id_barang = p_id_barang AND id_gudang = p_id_gudang;
    
    UPDATE tbl_inventori
    SET stok_tersedia = stok_tersedia - p_jumlah,
        stok_reserved = stok_reserved - p_jumlah
    WHERE id_barang = p_id_barang AND id_gudang = p_id_gudang;
    
    INSERT INTO tbl_mutasi_stok 
    (id_barang, id_gudang, tipe_mutasi, jumlah, stok_sebelum, stok_sesudah, keterangan)
    VALUES 
    (p_id_barang, p_id_gudang, 'pengiriman', -p_jumlah, v_stok_sebelum, v_stok_sebelum - p_jumlah, 'Update dari pengiriman');
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_barang`
--

CREATE TABLE `tbl_barang` (
  `id_barang` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `kode_barang` varchar(20) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `satuan` varchar(20) NOT NULL,
  `harga_beli` decimal(12,2) NOT NULL,
  `harga_jual` decimal(12,2) DEFAULT NULL,
  `berat_satuan` decimal(8,2) DEFAULT NULL,
  `volume_satuan` decimal(8,2) DEFAULT NULL,
  `status` enum('aktif','nonaktif','discontinued') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_barang`
--

INSERT INTO `tbl_barang` (`id_barang`, `id_kategori`, `kode_barang`, `nama_barang`, `deskripsi`, `satuan`, `harga_beli`, `harga_jual`, `berat_satuan`, `volume_satuan`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'ELEC-001', 'Lampu LED 10W', 'Lampu hemat energi warna putih', 'pcs', 25000.00, 45000.00, 0.20, 0.05, 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35'),
(2, 1, 'ELEC-002', 'Charger USB 2A', 'Charger universal untuk smartphone', 'pcs', 15000.00, 29000.00, 0.10, 0.02, 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35'),
(3, 2, 'TEXT-001', 'T-Shirt Kaos Polos', 'T-shirt katun premium', 'pcs', 30000.00, 65000.00, 0.15, 0.01, 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35'),
(4, 3, 'MAKAN-001', 'Minyak Goreng 2L', 'Minyak goreng berkualitas', 'botol', 20000.00, 35000.00, 2.00, 0.02, 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35'),
(5, 4, 'PRTG-001', 'Panci Stainless 3L', 'Panci masak bahan stainless steel', 'pcs', 85000.00, 150000.00, 1.20, 0.02, 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_customer`
--

CREATE TABLE `tbl_customer` (
  `id_customer` int(11) NOT NULL,
  `nama_customer` varchar(150) NOT NULL,
  `tipe_customer` enum('retail','grosir','cabang','outlet') DEFAULT 'retail',
  `alamat` text NOT NULL,
  `kota` varchar(50) NOT NULL,
  `provinsi` varchar(50) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `nomor_telepon` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `kontak_person` varchar(100) DEFAULT NULL,
  `nomor_rekening` varchar(20) DEFAULT NULL,
  `bank` varchar(50) DEFAULT NULL,
  `syarat_pembayaran` varchar(50) DEFAULT NULL,
  `status` enum('aktif','nonaktif','blacklist') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_customer`
--

INSERT INTO `tbl_customer` (`id_customer`, `nama_customer`, `tipe_customer`, `alamat`, `kota`, `provinsi`, `kode_pos`, `nomor_telepon`, `email`, `kontak_person`, `nomor_rekening`, `bank`, `syarat_pembayaran`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Toko Elektronik Jaya', 'retail', 'Jl. Malioboro No. 23, Yogyakarta', 'Yogyakarta', 'DI Yogyakarta', '55123', '0274123456', 'toko.jaya@email.com', 'Dewi Kusuma', '5555666677', 'BCA', 'Net 7', 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35'),
(2, 'Grosir Fashion Jakarta', 'grosir', 'Jl. Tanah Abang No. 78, Jakarta', 'Jakarta', 'DKI Jakarta', '12120', '0219999888', 'grosir.fashion@email.com', 'Hendra Wijaya', '8888999900', 'BNI', 'Net 14', 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35'),
(3, 'Cabang Surabaya', 'cabang', 'Jl. Urip Sumoharjo No. 101, Surabaya', 'Surabaya', 'Jawa Timur', '60118', '0315551234', 'cabang.surabaya@email.com', 'Eka Putri', '1111222233', 'Mandiri', 'Intern', 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_detail_laporan_stok`
--

CREATE TABLE `tbl_detail_laporan_stok` (
  `id_detail_laporan` int(11) NOT NULL,
  `id_laporan` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `stok_awal` int(11) DEFAULT NULL,
  `stok_masuk` int(11) DEFAULT 0,
  `stok_keluar` int(11) DEFAULT 0,
  `stok_akhir` int(11) DEFAULT NULL,
  `nilai_stok` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_detail_penerimaan`
--

CREATE TABLE `tbl_detail_penerimaan` (
  `id_detail_penerimaan` int(11) NOT NULL,
  `id_penerimaan` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `jumlah_pesan` int(11) NOT NULL,
  `jumlah_diterima` int(11) DEFAULT 0,
  `jumlah_rusak` int(11) DEFAULT 0,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(15,2) GENERATED ALWAYS AS (`jumlah_diterima` * `harga_satuan`) STORED,
  `nomor_batch` varchar(50) DEFAULT NULL,
  `tanggal_exp` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_detail_pengiriman`
--

CREATE TABLE `tbl_detail_pengiriman` (
  `id_detail_pengiriman` int(11) NOT NULL,
  `id_pengiriman` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `jumlah_order` int(11) NOT NULL,
  `jumlah_kirim` int(11) DEFAULT 0,
  `jumlah_kembali` int(11) DEFAULT 0,
  `harga_satuan` decimal(12,2) NOT NULL,
  `subtotal` decimal(15,2) GENERATED ALWAYS AS (`jumlah_kirim` * `harga_satuan`) STORED,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_detail_transfer_gudang`
--

CREATE TABLE `tbl_detail_transfer_gudang` (
  `id_detail_transfer` int(11) NOT NULL,
  `id_transfer` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_gudang`
--

CREATE TABLE `tbl_gudang` (
  `id_gudang` int(11) NOT NULL,
  `nama_gudang` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `kota` varchar(50) NOT NULL,
  `provinsi` varchar(50) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `kapasitas_total` decimal(10,2) NOT NULL,
  `luas_area` decimal(10,2) DEFAULT NULL,
  `jenis_gudang` enum('umum','berpendingin','berbahaya') DEFAULT 'umum',
  `status` enum('aktif','maintenance') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_gudang`
--

INSERT INTO `tbl_gudang` (`id_gudang`, `nama_gudang`, `alamat`, `kota`, `provinsi`, `kode_pos`, `kapasitas_total`, `luas_area`, `jenis_gudang`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Gudang Pusat Jakarta', 'Jl. Merdeka No. 123, Jakarta', 'Jakarta', 'DKI Jakarta', '12345', 5000.00, 2500.00, 'umum', 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35'),
(2, 'Gudang Cabang Surabaya', 'Jl. Ahmad Yani No. 45, Surabaya', 'Surabaya', 'Jawa Timur', '60123', 3000.00, 1500.00, 'umum', 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35'),
(3, 'Gudang Cold Storage', 'Jl. Industri No. 78, Jakarta', 'Jakarta', 'DKI Jakarta', '12346', 2000.00, 1000.00, 'berpendingin', 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_inventori`
--

CREATE TABLE `tbl_inventori` (
  `id_inventori` int(11) NOT NULL,
  `id_gudang` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `stok_tersedia` int(11) DEFAULT 0,
  `stok_minimum` int(11) DEFAULT 10,
  `stok_maksimum` int(11) DEFAULT 1000,
  `stok_reserved` int(11) DEFAULT 0,
  `update_terakhir` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_inventori`
--

INSERT INTO `tbl_inventori` (`id_inventori`, `id_gudang`, `id_barang`, `stok_tersedia`, `stok_minimum`, `stok_maksimum`, `stok_reserved`, `update_terakhir`) VALUES
(1, 1, 1, 150, 20, 500, 0, '2026-07-24 13:06:35'),
(2, 1, 2, 100, 15, 300, 0, '2026-07-24 13:06:35'),
(3, 1, 3, 200, 30, 600, 0, '2026-07-24 13:06:35'),
(4, 1, 4, 80, 20, 200, 0, '2026-07-24 13:06:35'),
(5, 1, 5, 50, 10, 150, 0, '2026-07-24 13:06:35'),
(6, 2, 1, 75, 20, 300, 0, '2026-07-24 13:06:35'),
(7, 2, 2, 60, 15, 200, 0, '2026-07-24 13:06:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kategori_barang`
--

CREATE TABLE `tbl_kategori_barang` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_kategori_barang`
--

INSERT INTO `tbl_kategori_barang` (`id_kategori`, `nama_kategori`, `deskripsi`, `status`, `created_at`) VALUES
(1, 'Elektronik', 'Produk elektronik dan gadget', 'aktif', '2026-07-24 13:06:35'),
(2, 'Tekstil', 'Produk pakaian dan tekstil', 'aktif', '2026-07-24 13:06:35'),
(3, 'Makanan', 'Produk makanan dan minuman', 'aktif', '2026-07-24 13:06:35'),
(4, 'Peralatan Rumah Tangga', 'Peralatan dapur dan rumah tangga', 'aktif', '2026-07-24 13:06:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_laporan_stok`
--

CREATE TABLE `tbl_laporan_stok` (
  `id_laporan` int(11) NOT NULL,
  `id_gudang` int(11) NOT NULL,
  `tanggal_laporan` date NOT NULL,
  `total_jenis_barang` int(11) DEFAULT 0,
  `total_unit_stok` int(11) DEFAULT 0,
  `total_nilai_stok` decimal(15,2) DEFAULT 0.00,
  `jumlah_barang_minimum` int(11) DEFAULT 0,
  `jumlah_barang_maksimum` int(11) DEFAULT 0,
  `status` enum('draft','final') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_lokasi_rak`
--

CREATE TABLE `tbl_lokasi_rak` (
  `id_rak` int(11) NOT NULL,
  `id_gudang` int(11) NOT NULL,
  `nomor_rak` varchar(10) NOT NULL,
  `baris` int(11) NOT NULL,
  `kolom` int(11) NOT NULL,
  `tingkat` int(11) NOT NULL,
  `kapasitas` decimal(10,2) NOT NULL,
  `kapasitas_tersisa` decimal(10,2) NOT NULL,
  `tipe_rak` enum('shelf','pallet','cantilever') DEFAULT 'shelf',
  `status` enum('kosong','terisi','penuh') DEFAULT 'kosong',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_lokasi_rak`
--

INSERT INTO `tbl_lokasi_rak` (`id_rak`, `id_gudang`, `nomor_rak`, `baris`, `kolom`, `tingkat`, `kapasitas`, `kapasitas_tersisa`, `tipe_rak`, `status`, `created_at`) VALUES
(1, 1, 'A01', 1, 1, 3, 500.00, 500.00, 'shelf', 'kosong', '2026-07-24 13:06:35'),
(2, 1, 'A02', 1, 2, 3, 500.00, 500.00, 'shelf', 'kosong', '2026-07-24 13:06:35'),
(3, 1, 'B01', 2, 1, 2, 800.00, 800.00, 'pallet', 'kosong', '2026-07-24 13:06:35'),
(4, 2, 'A01', 1, 1, 3, 300.00, 300.00, 'shelf', 'kosong', '2026-07-24 13:06:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_mutasi_stok`
--

CREATE TABLE `tbl_mutasi_stok` (
  `id_mutasi` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `id_gudang` int(11) NOT NULL,
  `tipe_mutasi` enum('penerimaan','pengiriman','retur','koreksi','rusak','hilang','transfer') DEFAULT 'penerimaan',
  `jumlah` int(11) NOT NULL,
  `stok_sebelum` int(11) NOT NULL,
  `stok_sesudah` int(11) NOT NULL,
  `referensi_tipe` varchar(30) DEFAULT NULL,
  `referensi_id` varchar(30) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal_mutasi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_penerimaan`
--

CREATE TABLE `tbl_penerimaan` (
  `id_penerimaan` int(11) NOT NULL,
  `nomor_penerimaan` varchar(30) NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `id_gudang` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `nomor_po` varchar(30) DEFAULT NULL,
  `tgl_penerimaan` date NOT NULL,
  `jam_penerimaan` time DEFAULT NULL,
  `status` enum('draft','diterima','diverifikasi','selesai') DEFAULT 'draft',
  `total_barang` int(11) DEFAULT 0,
  `total_biaya` decimal(15,2) DEFAULT 0.00,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Trigger `tbl_penerimaan`
--
DELIMITER $$
CREATE TRIGGER `trg_nomor_penerimaan_auto` BEFORE INSERT ON `tbl_penerimaan` FOR EACH ROW BEGIN
    IF NEW.nomor_penerimaan IS NULL OR NEW.nomor_penerimaan = '' THEN
        SET NEW.nomor_penerimaan = CONCAT('PEN-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', LPAD(AUTO_INCREMENT + 1, 4, '0'));
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pengguna`
--

CREATE TABLE `tbl_pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nomor_telepon` varchar(15) DEFAULT NULL,
  `role` enum('admin','manager_gudang','operator_penerimaan','operator_pengiriman','staff') DEFAULT 'staff',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_pengguna`
--

INSERT INTO `tbl_pengguna` (`id_pengguna`, `username`, `password`, `nama_lengkap`, `email`, `nomor_telepon`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin123', 'Admin System', 'admin@gudang.com', '081234567890', 'admin', 'aktif', '2026-07-24 13:06:34', '2026-07-24 13:06:34'),
(2, 'manager1', 'manager123', 'Manager Gudang 1', 'manager1@gudang.com', '081234567891', 'manager_gudang', 'aktif', '2026-07-24 13:06:34', '2026-07-24 13:06:34'),
(3, 'operator_terima', 'operator123', 'Operator Penerimaan', 'operator.terima@gudang.com', '081234567892', 'operator_penerimaan', 'aktif', '2026-07-24 13:06:34', '2026-07-24 13:06:34'),
(4, 'operator_kirim', 'operator123', 'Operator Pengiriman', 'operator.kirim@gudang.com', '081234567893', 'operator_pengiriman', 'aktif', '2026-07-24 13:06:34', '2026-07-24 13:06:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pengiriman`
--

CREATE TABLE `tbl_pengiriman` (
  `id_pengiriman` int(11) NOT NULL,
  `nomor_pengiriman` varchar(30) NOT NULL,
  `id_customer` int(11) NOT NULL,
  `id_gudang` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `tgl_pengiriman` date NOT NULL,
  `jam_pengiriman` time DEFAULT NULL,
  `status` enum('draft','dikemas','dikirim','sampai','dibatalkan') DEFAULT 'draft',
  `total_barang` int(11) DEFAULT 0,
  `total_harga` decimal(15,2) DEFAULT 0.00,
  `biaya_pengiriman` decimal(12,2) DEFAULT 0.00,
  `ongkos_kirim_dibayar_oleh` enum('customer','perusahaan') DEFAULT 'customer',
  `nomor_resi` varchar(50) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Trigger `tbl_pengiriman`
--
DELIMITER $$
CREATE TRIGGER `trg_nomor_pengiriman_auto` BEFORE INSERT ON `tbl_pengiriman` FOR EACH ROW BEGIN
    IF NEW.nomor_pengiriman IS NULL OR NEW.nomor_pengiriman = '' THEN
        SET NEW.nomor_pengiriman = CONCAT('KIR-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', LPAD(AUTO_INCREMENT + 1, 4, '0'));
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_supplier`
--

CREATE TABLE `tbl_supplier` (
  `id_supplier` int(11) NOT NULL,
  `nama_supplier` varchar(150) NOT NULL,
  `alamat` text NOT NULL,
  `kota` varchar(50) NOT NULL,
  `provinsi` varchar(50) DEFAULT NULL,
  `kode_pos` varchar(10) DEFAULT NULL,
  `nomor_telepon` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `kontak_person` varchar(100) DEFAULT NULL,
  `nomor_rekening` varchar(20) DEFAULT NULL,
  `bank` varchar(50) DEFAULT NULL,
  `syarat_pembayaran` varchar(50) DEFAULT NULL,
  `status` enum('aktif','nonaktif','blacklist') DEFAULT 'aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_supplier`
--

INSERT INTO `tbl_supplier` (`id_supplier`, `nama_supplier`, `alamat`, `kota`, `provinsi`, `kode_pos`, `nomor_telepon`, `email`, `kontak_person`, `nomor_rekening`, `bank`, `syarat_pembayaran`, `status`, `created_at`, `updated_at`) VALUES
(1, 'PT Elektronik Indonesia', 'Jl. Gatot Subroto No. 12, Jakarta', 'Jakarta', 'DKI Jakarta', '12310', '0213456789', 'info@elekindo.com', 'Budi Santoso', '1234567890', 'BCA', 'Net 30', 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35'),
(2, 'CV Tekstil Bekasi', 'Jl. Jend Sudirman No. 45, Bekasi', 'Bekasi', 'Jawa Barat', '17123', '0218765432', 'sales@tekstilbekasi.com', 'Siti Rahma', '0987654321', 'Mandiri', 'Net 14', 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35'),
(3, 'PT Produk Pangan Nusantara', 'Jl. Industri Blok C No. 8, Tangerang', 'Tangerang', 'Banten', '15123', '0215555555', 'sales@pgnusantara.com', 'Hari Wicaksono', '1122334455', 'BRI', 'COD', 'aktif', '2026-07-24 13:06:35', '2026-07-24 13:06:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_transfer_gudang`
--

CREATE TABLE `tbl_transfer_gudang` (
  `id_transfer` int(11) NOT NULL,
  `nomor_transfer` varchar(30) NOT NULL,
  `id_gudang_asal` int(11) NOT NULL,
  `id_gudang_tujuan` int(11) NOT NULL,
  `id_pengguna` int(11) NOT NULL,
  `tgl_transfer` date NOT NULL,
  `status` enum('draft','dikirim','diterima') DEFAULT 'draft',
  `total_barang` int(11) DEFAULT 0,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_nilai_stok_gudang`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_nilai_stok_gudang` (
`id_gudang` int(11)
,`nama_gudang` varchar(100)
,`jumlah_jenis` bigint(21)
,`total_unit` decimal(32,0)
,`nilai_stok` decimal(44,2)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_penerimaan_hari_ini`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_penerimaan_hari_ini` (
`nomor_penerimaan` varchar(30)
,`tgl_penerimaan` date
,`nama_supplier` varchar(150)
,`status` enum('draft','diterima','diverifikasi','selesai')
,`total_barang` int(11)
,`total_biaya` decimal(15,2)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_pengiriman_hari_ini`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_pengiriman_hari_ini` (
`nomor_pengiriman` varchar(30)
,`tgl_pengiriman` date
,`nama_customer` varchar(150)
,`status` enum('draft','dikemas','dikirim','sampai','dibatalkan')
,`total_barang` int(11)
,`total_harga` decimal(15,2)
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `v_stok_minimum`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `v_stok_minimum` (
`id_barang` int(11)
,`kode_barang` varchar(20)
,`nama_barang` varchar(150)
,`nama_gudang` varchar(100)
,`stok_tersedia` int(11)
,`stok_minimum` int(11)
,`kekurangan` bigint(12)
);

-- --------------------------------------------------------

--
-- Struktur untuk view `v_nilai_stok_gudang`
--
DROP TABLE IF EXISTS `v_nilai_stok_gudang`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_nilai_stok_gudang`  AS SELECT `g`.`id_gudang` AS `id_gudang`, `g`.`nama_gudang` AS `nama_gudang`, count(distinct `inv`.`id_barang`) AS `jumlah_jenis`, sum(`inv`.`stok_tersedia`) AS `total_unit`, sum(`inv`.`stok_tersedia` * `b`.`harga_beli`) AS `nilai_stok` FROM ((`tbl_gudang` `g` left join `tbl_inventori` `inv` on(`g`.`id_gudang` = `inv`.`id_gudang`)) left join `tbl_barang` `b` on(`inv`.`id_barang` = `b`.`id_barang`)) GROUP BY `g`.`id_gudang`, `g`.`nama_gudang` ORDER BY sum(`inv`.`stok_tersedia` * `b`.`harga_beli`) DESC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_penerimaan_hari_ini`
--
DROP TABLE IF EXISTS `v_penerimaan_hari_ini`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_penerimaan_hari_ini`  AS SELECT `p`.`nomor_penerimaan` AS `nomor_penerimaan`, `p`.`tgl_penerimaan` AS `tgl_penerimaan`, `s`.`nama_supplier` AS `nama_supplier`, `p`.`status` AS `status`, `p`.`total_barang` AS `total_barang`, `p`.`total_biaya` AS `total_biaya` FROM (`tbl_penerimaan` `p` join `tbl_supplier` `s` on(`p`.`id_supplier` = `s`.`id_supplier`)) WHERE cast(`p`.`tgl_penerimaan` as date) = curdate() ORDER BY `p`.`tgl_penerimaan` DESC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_pengiriman_hari_ini`
--
DROP TABLE IF EXISTS `v_pengiriman_hari_ini`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_pengiriman_hari_ini`  AS SELECT `pk`.`nomor_pengiriman` AS `nomor_pengiriman`, `pk`.`tgl_pengiriman` AS `tgl_pengiriman`, `c`.`nama_customer` AS `nama_customer`, `pk`.`status` AS `status`, `pk`.`total_barang` AS `total_barang`, `pk`.`total_harga` AS `total_harga` FROM (`tbl_pengiriman` `pk` join `tbl_customer` `c` on(`pk`.`id_customer` = `c`.`id_customer`)) WHERE cast(`pk`.`tgl_pengiriman` as date) = curdate() ORDER BY `pk`.`tgl_pengiriman` DESC ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_stok_minimum`
--
DROP TABLE IF EXISTS `v_stok_minimum`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_stok_minimum`  AS SELECT `b`.`id_barang` AS `id_barang`, `b`.`kode_barang` AS `kode_barang`, `b`.`nama_barang` AS `nama_barang`, `g`.`nama_gudang` AS `nama_gudang`, `inv`.`stok_tersedia` AS `stok_tersedia`, `inv`.`stok_minimum` AS `stok_minimum`, `inv`.`stok_minimum`- `inv`.`stok_tersedia` AS `kekurangan` FROM ((`tbl_inventori` `inv` join `tbl_barang` `b` on(`inv`.`id_barang` = `b`.`id_barang`)) join `tbl_gudang` `g` on(`inv`.`id_gudang` = `g`.`id_gudang`)) WHERE `inv`.`stok_tersedia` <= `inv`.`stok_minimum` ORDER BY `inv`.`stok_minimum`- `inv`.`stok_tersedia` DESC ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`),
  ADD KEY `idx_kategori` (`id_kategori`),
  ADD KEY `idx_kode` (`kode_barang`),
  ADD KEY `idx_nama` (`nama_barang`),
  ADD KEY `idx_status` (`status`);

--
-- Indeks untuk tabel `tbl_customer`
--
ALTER TABLE `tbl_customer`
  ADD PRIMARY KEY (`id_customer`),
  ADD KEY `idx_nama` (`nama_customer`),
  ADD KEY `idx_kota` (`kota`),
  ADD KEY `idx_tipe` (`tipe_customer`),
  ADD KEY `idx_status` (`status`);

--
-- Indeks untuk tabel `tbl_detail_laporan_stok`
--
ALTER TABLE `tbl_detail_laporan_stok`
  ADD PRIMARY KEY (`id_detail_laporan`),
  ADD KEY `idx_laporan` (`id_laporan`),
  ADD KEY `idx_barang` (`id_barang`);

--
-- Indeks untuk tabel `tbl_detail_penerimaan`
--
ALTER TABLE `tbl_detail_penerimaan`
  ADD PRIMARY KEY (`id_detail_penerimaan`),
  ADD KEY `idx_penerimaan` (`id_penerimaan`),
  ADD KEY `idx_barang` (`id_barang`);

--
-- Indeks untuk tabel `tbl_detail_pengiriman`
--
ALTER TABLE `tbl_detail_pengiriman`
  ADD PRIMARY KEY (`id_detail_pengiriman`),
  ADD KEY `idx_pengiriman` (`id_pengiriman`),
  ADD KEY `idx_barang` (`id_barang`);

--
-- Indeks untuk tabel `tbl_detail_transfer_gudang`
--
ALTER TABLE `tbl_detail_transfer_gudang`
  ADD PRIMARY KEY (`id_detail_transfer`),
  ADD KEY `idx_transfer` (`id_transfer`),
  ADD KEY `idx_barang` (`id_barang`);

--
-- Indeks untuk tabel `tbl_gudang`
--
ALTER TABLE `tbl_gudang`
  ADD PRIMARY KEY (`id_gudang`),
  ADD KEY `idx_kota` (`kota`),
  ADD KEY `idx_status` (`status`);

--
-- Indeks untuk tabel `tbl_inventori`
--
ALTER TABLE `tbl_inventori`
  ADD PRIMARY KEY (`id_inventori`),
  ADD UNIQUE KEY `uk_inventori` (`id_gudang`,`id_barang`),
  ADD KEY `idx_gudang` (`id_gudang`),
  ADD KEY `idx_barang` (`id_barang`),
  ADD KEY `idx_stok_minimum` (`stok_tersedia`,`stok_minimum`);

--
-- Indeks untuk tabel `tbl_kategori_barang`
--
ALTER TABLE `tbl_kategori_barang`
  ADD PRIMARY KEY (`id_kategori`),
  ADD KEY `idx_nama` (`nama_kategori`);

--
-- Indeks untuk tabel `tbl_laporan_stok`
--
ALTER TABLE `tbl_laporan_stok`
  ADD PRIMARY KEY (`id_laporan`),
  ADD UNIQUE KEY `uk_laporan` (`id_gudang`,`tanggal_laporan`),
  ADD KEY `idx_gudang` (`id_gudang`),
  ADD KEY `idx_tanggal` (`tanggal_laporan`);

--
-- Indeks untuk tabel `tbl_lokasi_rak`
--
ALTER TABLE `tbl_lokasi_rak`
  ADD PRIMARY KEY (`id_rak`),
  ADD UNIQUE KEY `uk_rak_gudang` (`id_gudang`,`nomor_rak`),
  ADD KEY `idx_gudang` (`id_gudang`),
  ADD KEY `idx_status` (`status`);

--
-- Indeks untuk tabel `tbl_mutasi_stok`
--
ALTER TABLE `tbl_mutasi_stok`
  ADD PRIMARY KEY (`id_mutasi`),
  ADD KEY `idx_barang` (`id_barang`),
  ADD KEY `idx_gudang` (`id_gudang`),
  ADD KEY `idx_tanggal` (`tanggal_mutasi`),
  ADD KEY `idx_tipe` (`tipe_mutasi`),
  ADD KEY `idx_referensi` (`referensi_tipe`,`referensi_id`);

--
-- Indeks untuk tabel `tbl_penerimaan`
--
ALTER TABLE `tbl_penerimaan`
  ADD PRIMARY KEY (`id_penerimaan`),
  ADD UNIQUE KEY `nomor_penerimaan` (`nomor_penerimaan`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `idx_supplier` (`id_supplier`),
  ADD KEY `idx_gudang` (`id_gudang`),
  ADD KEY `idx_tanggal` (`tgl_penerimaan`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_nomor` (`nomor_penerimaan`);

--
-- Indeks untuk tabel `tbl_pengguna`
--
ALTER TABLE `tbl_pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_role` (`role`);

--
-- Indeks untuk tabel `tbl_pengiriman`
--
ALTER TABLE `tbl_pengiriman`
  ADD PRIMARY KEY (`id_pengiriman`),
  ADD UNIQUE KEY `nomor_pengiriman` (`nomor_pengiriman`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `idx_customer` (`id_customer`),
  ADD KEY `idx_gudang` (`id_gudang`),
  ADD KEY `idx_tanggal` (`tgl_pengiriman`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_nomor` (`nomor_pengiriman`);

--
-- Indeks untuk tabel `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  ADD PRIMARY KEY (`id_supplier`),
  ADD KEY `idx_nama` (`nama_supplier`),
  ADD KEY `idx_kota` (`kota`),
  ADD KEY `idx_status` (`status`);

--
-- Indeks untuk tabel `tbl_transfer_gudang`
--
ALTER TABLE `tbl_transfer_gudang`
  ADD PRIMARY KEY (`id_transfer`),
  ADD UNIQUE KEY `nomor_transfer` (`nomor_transfer`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `idx_asal` (`id_gudang_asal`),
  ADD KEY `idx_tujuan` (`id_gudang_tujuan`),
  ADD KEY `idx_tanggal` (`tgl_transfer`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `tbl_customer`
--
ALTER TABLE `tbl_customer`
  MODIFY `id_customer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tbl_detail_laporan_stok`
--
ALTER TABLE `tbl_detail_laporan_stok`
  MODIFY `id_detail_laporan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_detail_penerimaan`
--
ALTER TABLE `tbl_detail_penerimaan`
  MODIFY `id_detail_penerimaan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_detail_pengiriman`
--
ALTER TABLE `tbl_detail_pengiriman`
  MODIFY `id_detail_pengiriman` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_detail_transfer_gudang`
--
ALTER TABLE `tbl_detail_transfer_gudang`
  MODIFY `id_detail_transfer` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_gudang`
--
ALTER TABLE `tbl_gudang`
  MODIFY `id_gudang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tbl_inventori`
--
ALTER TABLE `tbl_inventori`
  MODIFY `id_inventori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tbl_kategori_barang`
--
ALTER TABLE `tbl_kategori_barang`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tbl_laporan_stok`
--
ALTER TABLE `tbl_laporan_stok`
  MODIFY `id_laporan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_lokasi_rak`
--
ALTER TABLE `tbl_lokasi_rak`
  MODIFY `id_rak` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tbl_mutasi_stok`
--
ALTER TABLE `tbl_mutasi_stok`
  MODIFY `id_mutasi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_penerimaan`
--
ALTER TABLE `tbl_penerimaan`
  MODIFY `id_penerimaan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_pengguna`
--
ALTER TABLE `tbl_pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tbl_pengiriman`
--
ALTER TABLE `tbl_pengiriman`
  MODIFY `id_pengiriman` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tbl_transfer_gudang`
--
ALTER TABLE `tbl_transfer_gudang`
  MODIFY `id_transfer` int(11) NOT NULL AUTO_INCREMENT;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD CONSTRAINT `tbl_barang_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `tbl_kategori_barang` (`id_kategori`);

--
-- Ketidakleluasaan untuk tabel `tbl_detail_laporan_stok`
--
ALTER TABLE `tbl_detail_laporan_stok`
  ADD CONSTRAINT `tbl_detail_laporan_stok_ibfk_1` FOREIGN KEY (`id_laporan`) REFERENCES `tbl_laporan_stok` (`id_laporan`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_detail_laporan_stok_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `tbl_barang` (`id_barang`);

--
-- Ketidakleluasaan untuk tabel `tbl_detail_penerimaan`
--
ALTER TABLE `tbl_detail_penerimaan`
  ADD CONSTRAINT `tbl_detail_penerimaan_ibfk_1` FOREIGN KEY (`id_penerimaan`) REFERENCES `tbl_penerimaan` (`id_penerimaan`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_detail_penerimaan_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `tbl_barang` (`id_barang`);

--
-- Ketidakleluasaan untuk tabel `tbl_detail_pengiriman`
--
ALTER TABLE `tbl_detail_pengiriman`
  ADD CONSTRAINT `tbl_detail_pengiriman_ibfk_1` FOREIGN KEY (`id_pengiriman`) REFERENCES `tbl_pengiriman` (`id_pengiriman`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_detail_pengiriman_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `tbl_barang` (`id_barang`);

--
-- Ketidakleluasaan untuk tabel `tbl_detail_transfer_gudang`
--
ALTER TABLE `tbl_detail_transfer_gudang`
  ADD CONSTRAINT `tbl_detail_transfer_gudang_ibfk_1` FOREIGN KEY (`id_transfer`) REFERENCES `tbl_transfer_gudang` (`id_transfer`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_detail_transfer_gudang_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `tbl_barang` (`id_barang`);

--
-- Ketidakleluasaan untuk tabel `tbl_inventori`
--
ALTER TABLE `tbl_inventori`
  ADD CONSTRAINT `tbl_inventori_ibfk_1` FOREIGN KEY (`id_gudang`) REFERENCES `tbl_gudang` (`id_gudang`),
  ADD CONSTRAINT `tbl_inventori_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `tbl_barang` (`id_barang`);

--
-- Ketidakleluasaan untuk tabel `tbl_laporan_stok`
--
ALTER TABLE `tbl_laporan_stok`
  ADD CONSTRAINT `tbl_laporan_stok_ibfk_1` FOREIGN KEY (`id_gudang`) REFERENCES `tbl_gudang` (`id_gudang`);

--
-- Ketidakleluasaan untuk tabel `tbl_lokasi_rak`
--
ALTER TABLE `tbl_lokasi_rak`
  ADD CONSTRAINT `tbl_lokasi_rak_ibfk_1` FOREIGN KEY (`id_gudang`) REFERENCES `tbl_gudang` (`id_gudang`);

--
-- Ketidakleluasaan untuk tabel `tbl_mutasi_stok`
--
ALTER TABLE `tbl_mutasi_stok`
  ADD CONSTRAINT `tbl_mutasi_stok_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `tbl_barang` (`id_barang`),
  ADD CONSTRAINT `tbl_mutasi_stok_ibfk_2` FOREIGN KEY (`id_gudang`) REFERENCES `tbl_gudang` (`id_gudang`);

--
-- Ketidakleluasaan untuk tabel `tbl_penerimaan`
--
ALTER TABLE `tbl_penerimaan`
  ADD CONSTRAINT `tbl_penerimaan_ibfk_1` FOREIGN KEY (`id_supplier`) REFERENCES `tbl_supplier` (`id_supplier`),
  ADD CONSTRAINT `tbl_penerimaan_ibfk_2` FOREIGN KEY (`id_gudang`) REFERENCES `tbl_gudang` (`id_gudang`),
  ADD CONSTRAINT `tbl_penerimaan_ibfk_3` FOREIGN KEY (`id_pengguna`) REFERENCES `tbl_pengguna` (`id_pengguna`);

--
-- Ketidakleluasaan untuk tabel `tbl_pengiriman`
--
ALTER TABLE `tbl_pengiriman`
  ADD CONSTRAINT `tbl_pengiriman_ibfk_1` FOREIGN KEY (`id_customer`) REFERENCES `tbl_customer` (`id_customer`),
  ADD CONSTRAINT `tbl_pengiriman_ibfk_2` FOREIGN KEY (`id_gudang`) REFERENCES `tbl_gudang` (`id_gudang`),
  ADD CONSTRAINT `tbl_pengiriman_ibfk_3` FOREIGN KEY (`id_pengguna`) REFERENCES `tbl_pengguna` (`id_pengguna`);

--
-- Ketidakleluasaan untuk tabel `tbl_transfer_gudang`
--
ALTER TABLE `tbl_transfer_gudang`
  ADD CONSTRAINT `tbl_transfer_gudang_ibfk_1` FOREIGN KEY (`id_gudang_asal`) REFERENCES `tbl_gudang` (`id_gudang`),
  ADD CONSTRAINT `tbl_transfer_gudang_ibfk_2` FOREIGN KEY (`id_gudang_tujuan`) REFERENCES `tbl_gudang` (`id_gudang`),
  ADD CONSTRAINT `tbl_transfer_gudang_ibfk_3` FOREIGN KEY (`id_pengguna`) REFERENCES `tbl_pengguna` (`id_pengguna`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
