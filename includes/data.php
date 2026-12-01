<?php

$namaToko = "Computah";

// Data pengguna: password disimpan dalam bentuk HASH, bukan teks asli.
// Akun latihan: ngurah / ngurahaja dan ilham / ilhamforest
$pengguna = [
    "ngurah" => [
        "nama"     => "Ngurah CEO",
        "password" => '$2y$10$dRkUHhOsYDgSsX2jgX3OMeKZ9uIB.mTXt02vYneM2Gv6kV81d.yyu',
    ],
    "ilham" => [
        "nama"     => "Ilham For-Each",
        "password" => '$2y$10$lEgabzAKI8L2TXhxGmK2w.MpLv.E8Ea0ok9YzSnU5zRMVJQ3FCYru',
    ],
];


$produk = [
    "P001" => [
        "nama"     => "Kabel HDMI 5 Meter",
        "kategori" => "Kabel",
        "harga"    => 125000,
        "diskon"   => 5,          // dalam persen
        "stok"     => 5,
        "ikon"     => "assets/products/hdmi-cable.png",
    ],
    "P002" => [
        "nama"     => "VGA to HDMI (Bidirectional)",
        "kategori" => "Adapter",
        "harga"    => 105000,
        "diskon"   => 5,
        "stok"     => 7,
        "ikon"     => "assets/products/vga-hdmi-converter.png",
    ],
    "P003" => [
        "nama"     => "USB-C to USB-A 2 Meter (3A Max)",
        "kategori" => "Kabel",
        "harga"    => 57000,
        "diskon"   => 0,
        "stok"     => 2,
        "ikon"     => "assets/products/usba-usbc.png",
    ],
    "P004" => [
        "nama"     => "USB-C to USB-C 2 Meter (240W Max)",
        "kategori" => "Kabel",
        "harga"    => 235000,
        "diskon"   => 0,
        "stok"     => 0,
        "ikon"     => "assets/products/usbc-usbc.png",
    ],
    "P005" => [
        "nama"     => "USB-C (male) to USB-A (female, 3.0)",
        "kategori" => "Adapter",
        "harga"    => 45000,
        "diskon"   => 10,
        "stok"     => 12,
        "ikon"     => "assets/products/usbc-usba.png",
    ],
    "P006" => [
        "nama"     => "Keyboard Wireless Membrane 70%",
        "kategori" => "Aksesoris",
        "harga"    => 350000,
        "diskon"   => 20,
        "stok"     => 1,
        "ikon"     => "assets/products/wireless-keyboard.png",
    ],
    "P007" => [
        "nama"     => "Flashdisk 128GB USB-A 3.0",
        "kategori" => "Penyimpanan",
        "harga"    => 310000,
        "diskon"   => 0,
        "stok"     => 4,
        "ikon"     => "assets/products/generic-flashdisk.png",
    ],
    "P008" => [
        "nama"     => "Headset Flex (3.5mm)",
        "kategori" => "Aksesoris",
        "harga"    => 75000,
        "diskon"   => 15,
        "stok"     => 7,
        "ikon"     => "assets/products/headset.webp",
    ],
    "P009" => [
        "nama"     => "Webcam HD USB-A 2.0",
        "kategori" => "Aksesoris",
        "harga"    => 115000,
        "diskon"   => 30,
        "stok"     => 9,
        "ikon"     => "assets/products/generic-webcam.png",
    ],
];

// Contoh pesanan pelanggan: kode produk => jumlah yang dibeli
$pesanan = [
    "P001" => 2,
    "P003" => 3,
    "P006" => 1,
];
?>