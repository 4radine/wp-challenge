<?php
// ============================================
// HALAMAN KERANJANG (wajib login)
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

$judulHalaman = "Keranjang";
$halamanAktif = "keranjang.php";

$keranjang    = $_SESSION["keranjang"] ?? [];
$totalBelanja = 0;

foreach ($keranjang as $kode => $jumlah) {
    $totalBelanja += hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]) * $jumlah;
}

$potongan   = diskonBelanja($totalBelanja);
$totalBayar = $totalBelanja - $potongan;

require __DIR__ . '/includes/header.php';
?>

<h1 class="text-3xl font-bold">Keranjang Belanja</h1>
<p class="mb-6">Jumlah jenis produk: <?= jumlahItemBerbeda() ?> item</p>
<?php if (count($keranjang) === 0): ?>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <p class="mb-3">Keranjang masih kosong.</p>
        <a href="index.php" class="text-blue-600 underline">Lihat katalog</a>
    </div>

<?php else: ?>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <!-- Form terpisah agar tidak bentrok dengan form tombol Hapus di dalam tabel -->
        <form id="form-perbarui" action="keranjang-aksi.php" method="post"></form>

        <table class="w-full text-left">
            <tr class="border-b text-sm text-slate-500">
                <th class="py-2">Produk</th>
                <th class="text-center">Jumlah</th>
                <th class="text-right">Subtotal</th>
                <th></th>
            </tr>
            <?php foreach ($keranjang as $kode => $jumlah): ?>
                <?php $hargaAkhir = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]); ?>
                <tr class="border-b">
                    <td class="py-2"><img src="<?= $produk[$kode]["ikon"] ?>" class="h-7 inline"> <?= $produk[$kode]["nama"] ?></td>
                    <td class="text-center">
                        <input type="number"
                               form="form-perbarui"
                               name="jumlah[<?= $kode ?>]"
                               value="<?= $jumlah ?>"
                               min="0"
                               max="<?= $produk[$kode]["stok"] ?>"
                               class="w-16 border border-slate-300 rounded px-2 py-1 text-center">
                    </td>
                    <td class="text-right"><?= formatRupiah($hargaAkhir * $jumlah) ?></td>
                    <td class="text-right">
                        <form action="keranjang-aksi.php" method="post">
                            <input type="hidden" name="kode" value="<?= $kode ?>">
                            <button name="aksi" value="hapus" class="text-red-600 text-sm pl-3">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div class="mt-4 space-y-1">
            <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($totalBelanja) ?></span></p>
            <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($potongan) ?></span></p>
            <p class="flex justify-between text-xl font-bold border-t pt-2"><span>Total bayar</span><span><?= formatRupiah($totalBayar) ?></span></p>
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
            <form action="keranjang-aksi.php" method="post">
                <button name="aksi" value="kosongkan" class="text-sm text-slate-500 underline">Kosongkan keranjang</button>
            </form>

            <div class="flex items-center gap-2">
                <button type="submit" form="form-perbarui" name="aksi" value="perbarui"
                        class="bg-slate-200 text-slate-800 font-semibold px-4 py-2 rounded-lg hover:bg-slate-300">
                    Perbarui Keranjang
                </button>

                <form action="keranjang-aksi.php" method="post">
                    <button name="aksi" value="checkout"
                            class="bg-green-600 text-white font-semibold px-6 py-2 rounded-lg hover:bg-green-700">
                        Checkout
                    </button>
                </form>
            </div>
        </div>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>