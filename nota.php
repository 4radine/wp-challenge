<?php
// ============================================
// HALAMAN NOTA BELANJA (wajib login)
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

// Jika belum ada transaksi checkout, kembalikan ke katalog
if (!isset($_SESSION["nota"])) {
    pindahKe("index.php");
}

$nota         = $_SESSION["nota"];
$judulHalaman = "Nota Belanja";
$totalBelanja = 0;

require __DIR__ . '/includes/header.php';
?>

<div class="bg-white rounded-xl shadow p-6 max-w-lg mx-auto">
    <div class="border-b pb-4 mb-4">
        <h1 class="text-2xl font-bold">Nota Belanja</h1>
        <p class="text-sm text-slate-500"><?= e($namaToko) ?></p>
        <p class="text-sm text-slate-600 mt-2">Pembeli: <strong><?= e($nota["pembeli"]) ?></strong></p>
        <p class="text-sm text-slate-600">Waktu: <?= e($nota["waktu"]) ?></p>
    </div>

    <table class="w-full text-left text-sm mb-4">
        <tr class="border-b text-slate-500">
            <th class="py-2">Produk</th>
            <th class="text-center">Qty</th>
            <th class="text-right">Subtotal</th>
        </tr>
        <?php foreach ($nota["item"] as $kode => $jumlah): ?>
            <?php
            $hargaAkhir    = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]);
            $subtotal      = $hargaAkhir * $jumlah;
            $totalBelanja += $subtotal;
            ?>
            <tr class="border-b">
                <td class="py-2"><?= e($produk[$kode]["nama"]) ?></td>
                <td class="text-center"><?= $jumlah ?></td>
                <td class="text-right"><?= formatRupiah($subtotal) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php
    $potongan   = diskonBelanja($totalBelanja);
    $totalBayar = $totalBelanja - $potongan;
    ?>

    <div class="space-y-1 text-sm">
        <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($totalBelanja) ?></span></p>
        <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($potongan) ?></span></p>
        <p class="flex justify-between text-lg font-bold border-t pt-2 mt-2"><span>Total bayar</span><span><?= formatRupiah($totalBayar) ?></span></p>
    </div>

    <div class="mt-6 text-center">
        <a href="index.php" class="inline-block bg-blue-600 text-white font-semibold px-4 py-2 rounded-lg">
            Kembali ke Katalog
        </a>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>