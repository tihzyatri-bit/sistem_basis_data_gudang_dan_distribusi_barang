#  Sistem Basis Data Gudang dan Distribusi Barang

## Deskripsi
Sistem Basis Data Gudang dan Distribusi Barang merupakan proyek database berbasis MySQL yang dirancang untuk mengelola proses inventori pada sebuah gudang. Database ini mendukung pengelolaan data barang, supplier, customer, gudang, penerimaan barang, pengiriman barang, transfer antar gudang, serta pencatatan mutasi stok secara otomatis.

Proyek ini dibuat sebagai tugas mata kuliah **Sistem Basis Data**.

---

## Tujuan
- Mengelola data inventori gudang secara terstruktur.
- Mencatat proses penerimaan dan pengiriman barang.
- Mengelola transfer stok antar gudang.
- Memantau stok barang secara real-time.
- Menyediakan laporan nilai stok dan stok minimum.

---

## Fitur Database

### Master Data
- Data Barang
- Data Kategori Barang
- Data Supplier
- Data Customer
- Data Gudang

### Transaksi
- Penerimaan Barang
- Pengiriman Barang
- Transfer Antar Gudang
- Mutasi Stok
- Inventori

### Stored Procedure
- `sp_update_stok_penerimaan`
- `sp_update_stok_pengiriman`
- `sp_update_stok_transfer`
- `sp_simulasi_cursor_dan_error`

### Function
- `fn_cek_total_stok`
- `fn_hitung_nilai_stok`
- `fn_status_stok`

### Trigger
- Nomor Penerimaan Otomatis
- Nomor Pengiriman Otomatis
- Nomor Transfer Otomatis

### View
- `v_nilai_stok_gudang`
- `v_stok_minimum`

---

## Struktur Database

Database terdiri dari tabel berikut:

| Tabel | Fungsi |
|-------|--------|
| tbl_barang | Data barang |
| tbl_kategori_barang | Data kategori barang |
| tbl_supplier | Data supplier |
| tbl_customer | Data customer |
| tbl_gudang | Data gudang |
| tbl_inventori | Data stok barang |
| tbl_penerimaan | Transaksi penerimaan barang |
| tbl_pengiriman | Transaksi pengiriman barang |
| tbl_transfer_gudang | Transfer barang antar gudang |
| tbl_mutasi_stok | Riwayat perubahan stok |

---

## Relasi Database

- Kategori → Barang
- Barang → Inventori
- Gudang → Inventori
- Supplier → Penerimaan
- Customer → Pengiriman
- Gudang → Penerimaan
- Gudang → Pengiriman
- Gudang → Transfer Gudang
- Barang → Mutasi Stok

---

## Software yang Digunakan

- MySQL / MariaDB
- phpMyAdmin
- XAMPP
- Visual Studio Code
- GitHub

---

## Cara Menjalankan

1. Clone atau download repository.
2. Jalankan Apache dan MySQL pada XAMPP.
3. Buka phpMyAdmin.
4. Buat database **db_data_gudang**.
5. Import file **db_data_gudang.sql**.
6. Database siap digunakan.

---

## Isi Repository

```
📁 sistem_basis_data_gudang_dan_distribusi_barang
│
├── db_data_gudang.sql
├── README.md
└── Laporan Sistem Informasi Manajemen Gudang.pdf
```

---

## Hasil Implementasi

Database telah menerapkan:
- Normalisasi tabel
- Primary Key dan Foreign Key
- Stored Procedure
- Function
- Trigger
- View
- Cursor
- Exception Handling
- Transaction Control

Sehingga sistem mampu mengelola data gudang secara lebih aman, terstruktur, dan efisien.

