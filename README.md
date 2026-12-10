# Inventaris Komponen Lab (PHP & MySQL PDO)

Aplikasi web sederhana untuk mengelola katalog komponen elektronika dan sensor (seperti seri modul sensor `KY-xxx`, mikrokontroler, dll.) menggunakan **PHP Native (PDO)**, **MySQL**, dan **Tailwind CSS**. Proyek ini disusun sebagai implementasi latihan Pemrograman Web Pertemuan 7.

## Fitur Utama

* **Katalog Komponen (`index.php`):** Menampilkan seluruh daftar komponen beserta ringkasan total jenis item dan total stok tersedia.
* **Pencarian & Filter Dinamis:** Mendukung pencarian kata kunci (`LIKE`), filter status stok (semua, menipis `< 3`, atau habis `0`), filter rentang tahun masuk (`BETWEEN`), serta pengurutan (*sorting*) berdasarkan nama, stok, maupun tahun.
* **Tambah Data (`tambah.php`):** Form input komponen baru dengan validasi sisi server, *prepared statement* untuk mencegah SQL Injection, dan pola *Post-Redirect-Get* (PRG).
* **Keamanan Dasar:** Menggunakan *prepared statement* PDO untuk seluruh parameter input dan fungsi *helper* `e()` (`htmlspecialchars`) untuk mencegah XSS saat menampilkan data.

## Struktur Direktori

```text
├── includes/
│   └── helper.php          # Fungsi bantuan escaping HTML (e)
├── index.php               # Halaman utama, pencarian, filter & daftar kartu komponen
├── tambah.php              # Halaman form untuk menambah komponen baru
├── koneksi.php             # Konfigurasi koneksi PDO ke database MySQL
├── inventaris_lab.sql      # Skema tabel dan data awal komponen
└── README.md               # Dokumentasi proyek
```

## Cara Menjalankan di Lokal (XAMPP)

1. **Salin Proyek:** Letakkan folder proyek ini ke dalam direktori `htdocs` di instalasi XAMPP Anda (misalnya: `C:\xampp\htdocs\inventaris-lab`).
2. **Jalankan Server:** Buka **XAMPP Control Panel**, lalu klik **Start** pada modul **Apache** dan **MySQL**.
3. **Import Database:**
   * Buka `http://localhost/phpmyadmin` di browser.
   * Buat database baru atau langsung buka tab **Import**, lalu pilih file `inventaris_lab.sql` dan klik **Go/Import**.
4. **Sesuaikan Koneksi:** Pastikan kredensial di `koneksi.php` sesuai dengan konfigurasi MySQL lokal Anda (bawaan XAMPP: `host = "localhost"`, `username = "root"`, `password = ""`).
5. **Buka Aplikasi:** Akses `http://localhost/inventaris-lab` melalui browser.