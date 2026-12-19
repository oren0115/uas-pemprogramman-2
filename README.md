# GudangKita — Aplikasi Data Barang (UAS Web 2)

Aplikasi web CRUD untuk mengelola **kode barang, nama barang, harga, dan stok**.

Komentar identitas pada setiap file: `Kelas_UAS_07TPLE007_Nyoman_Astika.php` — NYOMAN ASTIKA, kelas 07TPLE007.

## Cara menjalankan

1. Pastikan MySQL/MariaDB aktif (Laragon / XAMPP).
2. Import database:

```sql
SOURCE database.sql;
```

atau buka `phpMyAdmin` lalu import file `database.sql`.

3. Jika password MySQL tidak kosong, ubah pada `koneksi.php`.
4. Jalankan server PHP di folder proyek:

```bash
php -S localhost:8080
```

5. Buka `http://localhost:8080`

## Fitur

- CRUD data barang
- Pencarian nama/kode
- Filter status aktif / tidak aktif
- Pengurutan data
- Validasi input (JavaScript + PHP)
- Perhitungan total nilai persediaan (harga × stok)
