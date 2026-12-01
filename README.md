# Praktikum 6 — Toko Digital "Computah" PHP (Session, Login & Keranjang)

Aplikasi web toko sederhana menggunakan PHP Session, `password_hash()` / `password_verify()`, Cookie, dan pola Post/Redirect/Get (PRG).

## Identitas Mahasiswa
* **Nama:** Naufal Aradine Anggadisastra
* **NIM:** 2501020107
* **Mata Kuliah:** Pemrograman Web

---

## Akun Uji
Gunakan akun berikut untuk menguji fitur autentikasi dan keranjang belanja:

| Nama | Username | Password |
| :--- | :--- | :--- |
| Ceo Ngurah | `ngurah` | `ngurahaja` |
| Ilham For-Each | `ilham` | `ilhamforest` |

---

## Tantangan yang Dikerjakan
Selain fitur utama pada modul praktikum, berikut fitur tantangan yang telah diimplementasikan:

1. ⭐ **Jumlah Item Berbeda**  
   Menampilkan total jenis/macam produk berbeda yang ada di dalam keranjang menggunakan `count($_SESSION["keranjang"])`.
2. ⭐⭐ **Checkout dengan Pola PRG**  
   Tombol **Checkout** memproses pesanan di `keranjang-aksi.php`, menyimpan rincian transaksi ke session sementara, mengosongkan keranjang, lalu mengalihkan (*redirect*) ke halaman `nota.php` untuk mencegah duplikasi transaksi saat halaman di-*refresh*.
3. ⭐⭐ **Isi Jumlah Langsung & Validasi Stok**  
   Mengganti tombol `+/-` dengan kolom input angka (`<input type="number">`) dan tombol **Perbarui Keranjang** sekaligus, dilengkapi validasi agar jumlah tidak melebihi stok yang tersedia.
4. ⭐⭐⭐ **Kembali ke Tujuan Setelah Login**  
   Menyimpan URL halaman yang hendak diakses (`$_SESSION["tujuan_login"]`) saat pengguna dialihkan ke halaman login, lalu mengembalikannya ke halaman tujuan tersebut setelah berhasil masuk.
5. ⭐⭐⭐ **Otomatis Logout (15 Menit Tidak Aktif)**  
   Mencatat waktu aktivitas terakhir (`time()`) pada session. Jika tidak ada aktivitas selama lebih dari 15 menit (900 detik), session otomatis dihancurkan dan pengguna diarahkan kembali ke halaman login.

---
