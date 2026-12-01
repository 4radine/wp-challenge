<?php

// ============================================
// FUNGSI SESSION
// ============================================

// Pindah ke halaman lain, lalu hentikan skrip
function pindahKe(string $alamat): void
{
    header("Location: $alamat");
    exit;
}

// Menyimpan pesan sekali tampil (flash message)
function aturFlash(string $pesan, string $jenis = "sukses"): void
{
    $_SESSION["flash"] = ["pesan" => $pesan, "jenis" => $jenis];
}

// Mengambil pesan sekali tampil, lalu menghapusnya
function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

// Halaman yang memanggil fungsi ini hanya bisa dibuka setelah login
// Halaman yang memanggil fungsi ini hanya bisa dibuka setelah login
function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        // Simpan URL tujuan (jika POST seperti klik +Keranjang, arahkan ke keranjang.php)
        $_SESSION["tujuan_login"] = ($_SERVER["REQUEST_METHOD"] === "GET")
            ? $_SERVER["REQUEST_URI"]
            : "keranjang.php";

        aturFlash("Silakan login terlebih dahulu.", "gagal");
        pindahKe("login.php");
    }
}

// Menghitung jumlah seluruh barang di keranjang
function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}

// Mengubah angka menjadi format Rupiah, contoh: 65000 -> "Rp 65.000"
function formatRupiah(float $angka): string
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Menghitung harga setelah dipotong diskon (persen)
function hargaSetelahDiskon(int $harga, int $persenDiskon = 0): int
{
    $potongan = $harga * $persenDiskon / 100;
    return (int) round($harga - $potongan);
}

// Menentukan label stok
function labelStok(int $stok): string
{
    return match (true) {
        $stok === 0 => "Habis",
        $stok < 5   => "Sisa $stok",
        default     => "Tersedia",
    };
}

// Menentukan warna badge Tailwind sesuai stok
function warnaStok(int $stok): string
{
    return match (true) {
        $stok === 0 => "bg-red-100 text-red-700",
        $stok < 5   => "bg-amber-100 text-amber-700",
        default     => "bg-green-100 text-green-700",
    };
}

// Menghitung total nilai seluruh stok (harga setelah diskon x stok)
function hitungNilaiStok(array $daftarProduk): int
{
    $total = 0;
    foreach ($daftarProduk as $item) {
        $total += hargaSetelahDiskon($item["harga"], $item["diskon"]) * $item["stok"];
    }
    return $total;
}

// Menghitung jumlah produk yang sedang diskon
function hitungProdukDiskon(array $daftarProduk): int
{
    $jumlah = 0;
    foreach ($daftarProduk as $item) {
        if ($item["diskon"] > 0) {
            $jumlah++;
        }
    }
    return $jumlah;
}

// Diskon tambahan berdasarkan total belanja
function diskonBelanja(int $totalBelanja): int
{
    $persen = match (true) {
        $totalBelanja >= 500000 => 15,
        $totalBelanja >= 200000 => 10,
        default                 => 0,
    };
    return (int) round($totalBelanja * $persen / 100);
}

function cariProdukTermurah(array $daftarProduk): array {
    $termurah = [];
    foreach ($daftarProduk as $item) {
        if (!isset($termurah["harga"]) || $item["harga"] < $termurah["harga"]) {
            $termurah = $item;
        }
    }
    return $termurah;
}

// Menghitung banyaknya jenis/macam produk berbeda di keranjang
function jumlahItemBerbeda(): int
{
    return count($_SESSION["keranjang"] ?? []);
}


function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}
?>