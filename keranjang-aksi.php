<?php
// ============================================
// PROSES KERANJANG: file ini tidak menampilkan apa pun.
// Setelah memproses data, pengguna dialihkan (Post/Redirect/Get).
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahKe("keranjang.php");
}

$aksi = $_POST["aksi"] ?? "";
$kode = $_POST["kode"] ?? "";

// Kode produk tunggal hanya wajib untuk aksi selain kosongkan, checkout, dan perbarui
if (!in_array($aksi, ["kosongkan", "checkout", "perbarui"]) && !isset($produk[$kode])) {
    aturFlash("Produk tidak ditemukan.", "gagal");
    pindahKe("keranjang.php");
}

// Keranjang berbentuk: kode produk => jumlah
$keranjang = $_SESSION["keranjang"] ?? [];

switch ($aksi) {
    case "tambah":
        $jumlahBaru = ($keranjang[$kode] ?? 0) + 1;

        if ($jumlahBaru > $produk[$kode]["stok"]) {
            aturFlash("Stok " . $produk[$kode]["nama"] . " tidak mencukupi.", "gagal");
        } else {
            $keranjang[$kode] = $jumlahBaru;
            aturFlash($produk[$kode]["nama"] . " ditambahkan ke keranjang.");
        }
        break;

    case "kurangi":
        if (isset($keranjang[$kode])) {
            $keranjang[$kode]--;
            if ($keranjang[$kode] <= 0) {
                unset($keranjang[$kode]);
            }
        }
        break;

    case "hapus":
        unset($keranjang[$kode]);
        aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        break;

    case "kosongkan":
        $keranjang = [];
        aturFlash("Keranjang dikosongkan.");
        break;
    
    case "checkout":
        if (count($keranjang) === 0) {
            aturFlash("Keranjang masih kosong.", "gagal");
            pindahKe("keranjang.php");
        }

        // Simpan data transaksi sementara di session untuk ditampilkan di nota.php
        $_SESSION["nota"] = [
            "pembeli" => $_SESSION["pengguna"]["nama"],
            "waktu"   => date("d-m-Y H:i"),
            "item"    => $keranjang,
        ];

        // Kosongkan keranjang
        $_SESSION["keranjang"] = [];

        aturFlash("Checkout berhasil! Berikut nota belanja Anda.");
        pindahKe("nota.php");
        break;
    
    case "perbarui":
        $daftarJumlah = $_POST["jumlah"] ?? [];
        $adaGagal     = false;

        foreach ($daftarJumlah as $kodeItem => $qty) {
            if (!isset($produk[$kodeItem])) {
                continue;
            }

            $jumlahBaru = (int) $qty;

            if ($jumlahBaru <= 0) {
                unset($keranjang[$kodeItem]);
            } elseif ($jumlahBaru > $produk[$kodeItem]["stok"]) {
                aturFlash("Stok " . $produk[$kodeItem]["nama"] . " hanya tersedia " . $produk[$kodeItem]["stok"] . ".", "gagal");
                $adaGagal = true;
                break; // Hentikan loop agar pesan gagal stok tidak tertimpa
            } else {
                $keranjang[$kodeItem] = $jumlahBaru;
            }
        }

        if (!$adaGagal) {
            aturFlash("Keranjang berhasil diperbarui.");
        }
        break;
}

$_SESSION["keranjang"] = $keranjang;

pindahKe("keranjang.php");