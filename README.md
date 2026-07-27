# Sistem Manajemen Basis Data Gudang dan Distribusi Barang

Proyek ini dikembangkan sebagai bentuk implementasi perancangan sistem informasi dan basis data relasional untuk mengelola operasional gudang, mulai dari pencatatan data master, transaksi penerimaan dan pengeluaran barang, hingga otomatisasi menggunakan objek basis data tingkat lanjut.

# Fitur Utama Sistem
* *Manajemen Data Master:** Pengelolaan data barang, data gudang, supplier, dan pelanggan secara terstruktur.
* *Otomatisasi Proses Bisnis (Stored Procedure & Function):** Mempermudah pemrosesan transaksi data dan validasi parameter secara otomatis di sisi *server*.
* *Trigger Otomatis:** Pembaruan stok barang secara otomatis saat terjadi transaksi penerimaan atau pengeluaran (*shipping*).
* *Audit Logging:** Pencatatan riwayat perubahan data (*Audit Trail*) secara otomatis ke dalam tabel log khusus.
* *Transaction Control & Exception Handling:** Menjamin integritas dan keamanan data dari kegagalan transaksi menggunakan mekanisme `COMMIT`, `ROLLBACK`, dan `SAVEPOINT`.
* Optimasi Kinerja (Indexing):** Penerapan indeks pada kolom-kolom pencatatan penting guna mempercepat performa eksekusi *query*.

# Struktur Basis Data (Bab II Laporan)
Database utama **`db_data_gudang`** terdiri dari beberapa tabel relasional utama:
1. `tbl_barang` - Menyimpan data master barang dan informasi stok terkini.
2. `tbl_gudang` - Menyimpan data lokasi atau unit gudang.
3. `tbl_penerimaan` & `tbl_detail_penerimaan` - Pencatatan transaksi barang masuk dari supplier.
4. `tbl_pengiriman` & `tbl_detail_pengiriman` - Pencatatan transaksi barang keluar ke pelanggan.
5. `tbl_audit_log` - Menyimpan rekaman riwayat aktivitas dan perubahan data sistem.


# Cara Instalasi & Penggunaan

1. *Clone Repositori Ini:*
   ```bash
   git clone [https://github.com/tihzyatri-bit/sistem_basis_data_gudang_dan_distribusi_barang.git](https://github.com/tihzyatri-bit/sistem_basis_data_gudang_dan_distribusi_barang.git)

 * Impor Basis Data:
   * Buka XAMPP Control Panel dan aktifkan modul Apache serta MySQL.
   * Buka browser dan akses http://localhost/html.tp/
   * Buat database baru dengan nama db_data_gudang.
   * Pilih database tersebut, lalu masuk ke tab Impor, unggah file .sql dari proyek ini, lalu klik Kirim.
 * Jalankan Proyek:
   * Pindahkan folder proyek ke direktori htdocs (jika menggunakan XAMPP).
   * Akses melalui browser sesuai dengan struktur direktori lokal proyekmu.
 Tim Pengembang
Proyek ini dikerjakan secara kolaboratif oleh: KELOMPOK 8
 * JENIATI YL SISANG (IK2411023)
 * AYU KARTIKA (IK2411036)
 * DESTRINA SANDIN PASALU (IK2411043)
 * THIZYA TRI FRIMA(IK2411057)
 * MERSI (IK2411045)