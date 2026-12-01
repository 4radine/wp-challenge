<?php
// File ini dipanggil PERTAMA KALI oleh setiap halaman.
session_start();

require_once __DIR__ . '/data.php';
require_once __DIR__ . '/fungsi.php';

// Cek otomatis logout jika tidak aktif selama 15 menit (900 detik)
$batasWaktu = 15 * 60;

if (isset($_SESSION["pengguna"])) {
    if (isset($_SESSION["aktivitas_terakhir"]) && (time() - $_SESSION["aktivitas_terakhir"]) > $batasWaktu) {
        $_SESSION = [];
        session_destroy();

        // Mulai session baru khusus untuk menyimpan flash message
        session_start();
        aturFlash("Sesi Anda berakhir karena 15 menit tidak aktif. Silakan login kembali.", "gagal");
        pindahKe("login.php");
    }

    // Perbarui waktu aktivitas terakhir setiap kali pengguna membuka halaman
    $_SESSION["aktivitas_terakhir"] = time();
}