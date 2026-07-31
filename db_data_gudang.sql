-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 31 Jul 2026 pada 15.11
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
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_simulasi_cursor_dan_error` (IN `p_id_gudang` INT)   BEGIN
    -- Deklarasi variabel untuk Cursor
    DECLARE v_nama_barang VARCHAR(150);
    DECLARE v_stok INT;
    DECLARE v_selesai INT DEFAULT 0;

    -- Deklarasi Exception Handling untuk menangani error umum / data tidak ditemukan
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_selesai = 1;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION 
    BEGIN
        -- Jika terjadi error SQL, batalkan perubahan (Rollback) dan beri pesan
        ROLLBACK;
        SELECT 'Terjadi kesalahan sistem saat memproses data!' AS pesan_error;
    END;

    -- Mulai Transaksi (Transaction Control)
    START TRANSACTION;

    -- Validasi apakah gudang ada
    IF NOT EXISTS (SELECT 1 FROM tbl_gudang WHERE id_gudang = p_id_gudang) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Gudang tidak terdaftar!';
    END IF;

    -- Blok Cursor untuk membaca daftar barang di gudang tertentu
    BEGIN
        -- Deklarasi Cursor
        DECLARE cur_stok CURSOR FOR 
            SELECT b.nama_barang, i.stok_tersedia 
            FROM tbl_inventori i
            JOIN tbl_barang b ON i.id_barang = b.id_barang
            WHERE i.id_gudang = p_id_gudang;

        -- Membuka Cursor
        OPEN cur_stok;

        baca_loop: LOOP
            FETCH cur_stok INTO v_nama_barang, v_stok;
            
            IF v_selesai = 1 THEN
                LEAVE baca_loop;
            END IF;

            -- Contoh proses: Anda bisa melakukan log atau pengecekan per baris di sini
            -- (Misal: deteksi stok tipis)
            
        END LOOP;

        CLOSE cur_stok;
    END;

    -- Simpan permanen transaksi jika berhasil
    COMMIT;
    SELECT 'Proses Cursor dan Exception Handling berhasil dieksekusi.' AS status_sukses;

END$$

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

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_update_stok_transfer` (IN `p_id_barang` INT, IN `p_id_gudang_asal` INT, IN `p_id_gudang_tujuan` INT, IN `p_jumlah` INT)   BEGIN
    DECLARE v_stok_asal_sebelum INT;
    DECLARE v_stok_tujuan_sebelum INT;
    
    SELECT stok_tersedia INTO v_stok_asal_sebelum
    FROM tbl_inventori
    WHERE id_barang = p_id_barang AND id_gudang = p_id_gudang_asal;
    
    SELECT COALESCE((SELECT stok_tersedia FROM tbl_inventori WHERE id_barang = p_id_barang AND id_gudang = p_id_gudang_tujuan), 0) 
    INTO v_stok_tujuan_sebelum;
    
    UPDATE tbl_inventori
    SET stok_tersedia = stok_tersedia - p_jumlah
    WHERE id_barang = p_id_barang AND id_gudang = p_id_gudang_asal;
    
    INSERT INTO tbl_mutasi_stok 
    (id_barang, id_gudang, tipe_mutasi, jumlah, stok_sebelum, stok_sesudah, keterangan)
    VALUES 
    (p_id_barang, p_id_gudang_asal, 'pengiriman', -p_jumlah, v_stok_asal_sebelum, v_stok_asal_sebelum - p_jumlah, 'Transfer Keluar ke Gudang Lain');

    IF NOT EXISTS (SELECT 1 FROM tbl_inventori WHERE id_barang = p_id_barang AND id_gudang = p_id_gudang_tujuan) THEN
        INSERT INTO tbl_inventori (id_gudang, id_barang, stok_tersedia, stok_minimum) 
        VALUES (p_id_gudang_tujuan, p_id_barang, 0, 10);
    END IF;

    UPDATE tbl_inventori
    SET stok_tersedia = stok_tersedia + p_jumlah
    WHERE id_barang = p_id_barang AND id_gudang = p_id_gudang_tujuan;
    
    INSERT INTO tbl_mutasi_stok 
    (id_barang, id_gudang, tipe_mutasi, jumlah, stok_sebelum, stok_sesudah, keterangan)
    VALUES 
    (p_id_barang, p_id_gudang_tujuan, 'penerimaan', p_jumlah, v_stok_tujuan_sebelum, v_stok_tujuan_sebelum + p_jumlah, 'Transfer Masuk dari Gudang Lain');
END$$

--
-- Fungsi
--
CREATE DEFINER=`root`@`localhost` FUNCTION `fn_cek_total_stok` (`p_id_barang` INT) RETURNS INT(11) DETERMINISTIC BEGIN
    DECLARE v_total_stok INT;
    SELECT COALESCE(SUM(stok_tersedia), 0) INTO v_total_stok
    FROM tbl_inventori
    WHERE id_barang = p_id_barang;
    RETURN v_total_stok;
END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `fn_hitung_nilai_stok` (`p_id_barang` INT, `p_id_gudang` INT) RETURNS DECIMAL(15,2) DETERMINISTIC BEGIN
    DECLARE v_nilai_total DECIMAL(15,2);
    SELECT COALESCE((inv.stok_tersedia * b.harga_beli), 0) INTO v_nilai_total
    FROM tbl_inventori inv
    JOIN tbl_barang b ON inv.id_barang = b.id_barang
    WHERE inv.id_barang = p_id_barang AND inv.id_gudang = p_id_gudang;
    RETURN COALESCE(v_nilai_total, 0.00);
END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `fn_status_stok` (`p_id_barang` INT, `p_id_gudang` INT) RETURNS VARCHAR(30) CHARSET utf8mb4 COLLATE utf8mb4_general_ci DETERMINISTIC BEGIN
    DECLARE v_stok INT;
    DECLARE v_min INT;
    DECLARE v_status VARCHAR(30);
    
    SELECT stok_tersedia, stok_minimum INTO v_stok, v_min
    FROM tbl_inventori
    WHERE id_barang = p_id_barang AND id_gudang = p_id_gudang;
    
    IF v_stok IS NULL THEN
        SET v_status = 'Tidak Terdaftar';
    ELSEIF v_stok <= v_min THEN
        SET v_status = 'PERINGATAN: Stok Menipis';
    ELSE
        SET v_status = 'Aman';
    END IF;
    
    RETURN v_status;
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
  `harga_beli` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_barang`
--

INSERT INTO `tbl_barang` (`id_barang`, `id_kategori`, `kode_barang`, `nama_barang`, `harga_beli`) VALUES
(1, 1, 'ELK-001', 'Smart TV 32 Inch', 2750000.00),
(2, 1, 'ELK-002', 'Kipas Angin Dinding', 150000.00),
(3, 2, 'PRK-001', 'Set Obeng Multifungsi', 75000.00),
(4, 3, 'ATK-001', 'Kertas HVS A4 80gr', 45000.00),
(5, 1, 'ELK-003', 'Kulkas 2 Pintu', 3500000.00),
(6, 1, 'ELK-004', 'Mesin Cuci 8kg', 2800000.00),
(7, 2, 'PRK-002', 'Tang Potong Besi', 55000.00),
(8, 2, 'PRK-003', 'Palu Karet', 35000.00),
(9, 5, 'ATK-002', 'Buku Tulis 58 Hal', 35000.00),
(10, 5, 'ATK-003', 'Pulpen Hitam Box', 25000.00),
(11, 6, 'FUR-001', 'Meja Kantor Minimalis', 750000.00),
(12, 6, 'FUR-002', 'Kursi Kerja Ergonomis', 500000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_customer`
--

CREATE TABLE `tbl_customer` (
  `id_customer` int(11) NOT NULL,
  `nama_customer` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_customer`
--

INSERT INTO `tbl_customer` (`id_customer`, `nama_customer`) VALUES
(1, 'Toko Maju Lancar'),
(2, 'Toko Maju Lancar'),
(3, 'Supermarket Sejahtera'),
(4, 'CV Abadi Jaya'),
(5, 'Toko Berkah Ilahi'),
(6, 'UD Sumber Rezeki'),
(7, 'Pt Mitra Usaha');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_gudang`
--

CREATE TABLE `tbl_gudang` (
  `id_gudang` int(11) NOT NULL,
  `nama_gudang` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_gudang`
--

INSERT INTO `tbl_gudang` (`id_gudang`, `nama_gudang`) VALUES
(1, 'Gudang Pusat'),
(2, 'Gudang Cabang'),
(3, 'Gudang Pusat Jakarta'),
(4, 'Gudang Cabang Surabaya');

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
  `stok_reserved` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_inventori`
--

INSERT INTO `tbl_inventori` (`id_inventori`, `id_gudang`, `id_barang`, `stok_tersedia`, `stok_minimum`, `stok_reserved`) VALUES
(3, 1, 1, 15, 5, -5),
(4, 1, 2, 30, 10, 0),
(5, 2, 3, 50, 10, 0),
(6, 2, 1, 5, 10, 0),
(7, 1, 3, 10, 5, 0),
(8, 1, 4, 8, 5, 0),
(9, 2, 5, 25, 10, 0),
(10, 2, 6, 40, 10, 0),
(11, 1, 7, 15, 5, 0),
(12, 2, 8, 12, 5, 0),
(13, 1, 9, 20, 5, 0),
(14, 2, 10, 15, 5, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kategori_barang`
--

CREATE TABLE `tbl_kategori_barang` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_kategori_barang`
--

INSERT INTO `tbl_kategori_barang` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Elektronik'),
(2, 'Perkakas'),
(3, 'Elektronik'),
(4, 'Perkakas Rumah Tangga'),
(5, 'Peralatan Kantor'),
(6, 'Furniture'),
(7, 'Peralatan Kebersihan');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_mutasi_stok`
--

CREATE TABLE `tbl_mutasi_stok` (
  `id_mutasi` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `id_gudang` int(11) NOT NULL,
  `tipe_mutasi` enum('penerimaan','pengiriman') DEFAULT 'penerimaan',
  `jumlah` int(11) NOT NULL,
  `stok_sebelum` int(11) NOT NULL,
  `stok_sesudah` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `tanggal_mutasi` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_mutasi_stok`
--

INSERT INTO `tbl_mutasi_stok` (`id_mutasi`, `id_barang`, `id_gudang`, `tipe_mutasi`, `jumlah`, `stok_sebelum`, `stok_sesudah`, `keterangan`, `tanggal_mutasi`) VALUES
(1, 1, 1, 'penerimaan', 10, 15, 25, 'Update dari penerimaan', '2026-07-31 11:48:45'),
(2, 1, 1, 'pengiriman', -5, 25, 20, 'Update dari pengiriman', '2026-07-31 11:49:27'),
(3, 1, 1, 'pengiriman', -5, 20, 15, 'Transfer Keluar ke Gudang Lain', '2026-07-31 11:50:01'),
(4, 1, 2, 'penerimaan', 5, 0, 5, 'Transfer Masuk dari Gudang Lain', '2026-07-31 11:50:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_penerimaan`
--

CREATE TABLE `tbl_penerimaan` (
  `id_penerimaan` int(11) NOT NULL,
  `nomor_penerimaan` varchar(30) NOT NULL,
  `id_supplier` int(11) NOT NULL,
  `id_gudang` int(11) NOT NULL,
  `tgl_penerimaan` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_penerimaan`
--

INSERT INTO `tbl_penerimaan` (`id_penerimaan`, `nomor_penerimaan`, `id_supplier`, `id_gudang`, `tgl_penerimaan`) VALUES
(1, 'PEN-20260731-0001', 1, 1, '2026-07-01'),
(2, 'PEN-20260731-0002', 2, 2, '2026-07-05');

--
-- Trigger `tbl_penerimaan`
--
DELIMITER $$
CREATE TRIGGER `trg_nomor_penerimaan_auto` BEFORE INSERT ON `tbl_penerimaan` FOR EACH ROW BEGIN
    IF NEW.nomor_penerimaan IS NULL OR NEW.nomor_penerimaan = '' THEN
        SET NEW.nomor_penerimaan = CONCAT('PEN-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', LPAD(COALESCE((SELECT MAX(id_penerimaan) FROM tbl_penerimaan), 0) + 1, 4, '0'));
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pengiriman`
--

CREATE TABLE `tbl_pengiriman` (
  `id_pengiriman` int(11) NOT NULL,
  `nomor_pengiriman` varchar(30) NOT NULL,
  `id_customer` int(11) NOT NULL,
  `id_gudang` int(11) NOT NULL,
  `tgl_pengiriman` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_pengiriman`
--

INSERT INTO `tbl_pengiriman` (`id_pengiriman`, `nomor_pengiriman`, `id_customer`, `id_gudang`, `tgl_pengiriman`) VALUES
(1, 'KIR-20260731-0001', 1, 1, '2026-07-10'),
(2, 'KIR-20260731-0002', 2, 2, '2026-07-12');

--
-- Trigger `tbl_pengiriman`
--
DELIMITER $$
CREATE TRIGGER `trg_nomor_pengiriman_auto` BEFORE INSERT ON `tbl_pengiriman` FOR EACH ROW BEGIN
    IF NEW.nomor_pengiriman IS NULL OR NEW.nomor_pengiriman = '' THEN
        SET NEW.nomor_pengiriman = CONCAT('KIR-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', LPAD(COALESCE((SELECT MAX(id_pengiriman) FROM tbl_pengiriman), 0) + 1, 4, '0'));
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
  `nama_supplier` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tbl_supplier`
--

INSERT INTO `tbl_supplier` (`id_supplier`, `nama_supplier`) VALUES
(1, 'PT Supplier Jaya'),
(2, 'PT Sumber Elektronik Jaya'),
(3, 'CV Perkakas Mandiri'),
(4, 'CV Makmur Sentosa'),
(5, 'UD Jaya Abadi'),
(6, 'PT Global Mandiri');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_transfer_gudang`
--

CREATE TABLE `tbl_transfer_gudang` (
  `id_transfer` int(11) NOT NULL,
  `nomor_transfer` varchar(30) NOT NULL,
  `id_gudang_asal` int(11) NOT NULL,
  `id_gudang_tujuan` int(11) NOT NULL,
  `tgl_transfer` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Trigger `tbl_transfer_gudang`
--
DELIMITER $$
CREATE TRIGGER `trg_nomor_transfer_auto` BEFORE INSERT ON `tbl_transfer_gudang` FOR EACH ROW BEGIN
    IF NEW.nomor_transfer IS NULL OR NEW.nomor_transfer = '' THEN
        SET NEW.nomor_transfer = CONCAT('TRF-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', LPAD(COALESCE((SELECT MAX(id_transfer) FROM tbl_transfer_gudang), 0) + 1, 4, '0'));
    END IF;
END
$$
DELIMITER ;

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

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_nilai_stok_gudang`  AS SELECT `g`.`id_gudang` AS `id_gudang`, `g`.`nama_gudang` AS `nama_gudang`, count(distinct `inv`.`id_barang`) AS `jumlah_jenis`, sum(`inv`.`stok_tersedia`) AS `total_unit`, sum(`inv`.`stok_tersedia` * `b`.`harga_beli`) AS `nilai_stok` FROM ((`tbl_gudang` `g` left join `tbl_inventori` `inv` on(`g`.`id_gudang` = `inv`.`id_gudang`)) left join `tbl_barang` `b` on(`inv`.`id_barang` = `b`.`id_barang`)) GROUP BY `g`.`id_gudang`, `g`.`nama_gudang` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `v_stok_minimum`
--
DROP TABLE IF EXISTS `v_stok_minimum`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_stok_minimum`  AS SELECT `b`.`id_barang` AS `id_barang`, `b`.`kode_barang` AS `kode_barang`, `b`.`nama_barang` AS `nama_barang`, `g`.`nama_gudang` AS `nama_gudang`, `inv`.`stok_tersedia` AS `stok_tersedia`, `inv`.`stok_minimum` AS `stok_minimum`, `inv`.`stok_minimum`- `inv`.`stok_tersedia` AS `kekurangan` FROM ((`tbl_inventori` `inv` join `tbl_barang` `b` on(`inv`.`id_barang` = `b`.`id_barang`)) join `tbl_gudang` `g` on(`inv`.`id_gudang` = `g`.`id_gudang`)) WHERE `inv`.`stok_tersedia` <= `inv`.`stok_minimum` ;

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD UNIQUE KEY `kode_barang` (`kode_barang`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `tbl_customer`
--
ALTER TABLE `tbl_customer`
  ADD PRIMARY KEY (`id_customer`);

--
-- Indeks untuk tabel `tbl_gudang`
--
ALTER TABLE `tbl_gudang`
  ADD PRIMARY KEY (`id_gudang`);

--
-- Indeks untuk tabel `tbl_inventori`
--
ALTER TABLE `tbl_inventori`
  ADD PRIMARY KEY (`id_inventori`),
  ADD KEY `id_gudang` (`id_gudang`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indeks untuk tabel `tbl_kategori_barang`
--
ALTER TABLE `tbl_kategori_barang`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `tbl_mutasi_stok`
--
ALTER TABLE `tbl_mutasi_stok`
  ADD PRIMARY KEY (`id_mutasi`),
  ADD KEY `id_barang` (`id_barang`),
  ADD KEY `id_gudang` (`id_gudang`);

--
-- Indeks untuk tabel `tbl_penerimaan`
--
ALTER TABLE `tbl_penerimaan`
  ADD PRIMARY KEY (`id_penerimaan`),
  ADD UNIQUE KEY `nomor_penerimaan` (`nomor_penerimaan`),
  ADD KEY `id_supplier` (`id_supplier`),
  ADD KEY `id_gudang` (`id_gudang`);

--
-- Indeks untuk tabel `tbl_pengiriman`
--
ALTER TABLE `tbl_pengiriman`
  ADD PRIMARY KEY (`id_pengiriman`),
  ADD UNIQUE KEY `nomor_pengiriman` (`nomor_pengiriman`),
  ADD KEY `id_customer` (`id_customer`),
  ADD KEY `id_gudang` (`id_gudang`);

--
-- Indeks untuk tabel `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- Indeks untuk tabel `tbl_transfer_gudang`
--
ALTER TABLE `tbl_transfer_gudang`
  ADD PRIMARY KEY (`id_transfer`),
  ADD UNIQUE KEY `nomor_transfer` (`nomor_transfer`),
  ADD KEY `id_gudang_asal` (`id_gudang_asal`),
  ADD KEY `id_gudang_tujuan` (`id_gudang_tujuan`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `tbl_customer`
--
ALTER TABLE `tbl_customer`
  MODIFY `id_customer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tbl_gudang`
--
ALTER TABLE `tbl_gudang`
  MODIFY `id_gudang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tbl_inventori`
--
ALTER TABLE `tbl_inventori`
  MODIFY `id_inventori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `tbl_kategori_barang`
--
ALTER TABLE `tbl_kategori_barang`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `tbl_mutasi_stok`
--
ALTER TABLE `tbl_mutasi_stok`
  MODIFY `id_mutasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tbl_penerimaan`
--
ALTER TABLE `tbl_penerimaan`
  MODIFY `id_penerimaan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tbl_pengiriman`
--
ALTER TABLE `tbl_pengiriman`
  MODIFY `id_pengiriman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `tbl_supplier`
--
ALTER TABLE `tbl_supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `tbl_transfer_gudang`
--
ALTER TABLE `tbl_transfer_gudang`
  MODIFY `id_transfer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tbl_barang`
--
ALTER TABLE `tbl_barang`
  ADD CONSTRAINT `tbl_barang_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `tbl_kategori_barang` (`id_kategori`);

--
-- Ketidakleluasaan untuk tabel `tbl_inventori`
--
ALTER TABLE `tbl_inventori`
  ADD CONSTRAINT `tbl_inventori_ibfk_1` FOREIGN KEY (`id_gudang`) REFERENCES `tbl_gudang` (`id_gudang`),
  ADD CONSTRAINT `tbl_inventori_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `tbl_barang` (`id_barang`);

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
  ADD CONSTRAINT `tbl_penerimaan_ibfk_2` FOREIGN KEY (`id_gudang`) REFERENCES `tbl_gudang` (`id_gudang`);

--
-- Ketidakleluasaan untuk tabel `tbl_pengiriman`
--
ALTER TABLE `tbl_pengiriman`
  ADD CONSTRAINT `tbl_pengiriman_ibfk_1` FOREIGN KEY (`id_customer`) REFERENCES `tbl_customer` (`id_customer`),
  ADD CONSTRAINT `tbl_pengiriman_ibfk_2` FOREIGN KEY (`id_gudang`) REFERENCES `tbl_gudang` (`id_gudang`);

--
-- Ketidakleluasaan untuk tabel `tbl_transfer_gudang`
--
ALTER TABLE `tbl_transfer_gudang`
  ADD CONSTRAINT `tbl_transfer_gudang_ibfk_1` FOREIGN KEY (`id_gudang_asal`) REFERENCES `tbl_gudang` (`id_gudang`),
  ADD CONSTRAINT `tbl_transfer_gudang_ibfk_2` FOREIGN KEY (`id_gudang_tujuan`) REFERENCES `tbl_gudang` (`id_gudang`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
