<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

$errors = [];
$nama = $merk = $tahun = $harga = $stok = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST["nama"] ?? "");
    $merk  = trim($_POST["merk"] ?? "");
    $tahun = trim($_POST["tahun"] ?? "");
    $stok  = trim($_POST["stok"] ?? "0");

    if ($nama === "") {
        $errors["nama"] = "Nama komponen wajib diisi.";
    } elseif (mb_strlen($nama) > 150) {
        $errors["nama"] = "Nama komponen maksimal 150 karakter.";
    }

    if ($merk === "") {
        $errors["merk"] = "Merk / pabrikan wajib diisi.";
    } elseif (mb_strlen($merk) > 100) {
        $errors["merk"] = "Merk maksimal 100 karakter.";
    }

    $tahunMaks = (int)date("Y") + 1;
    if (!preg_match('/^\d{4}$/', $tahun) || (int)$tahun < 1970 || (int)$tahun > $tahunMaks) {
        $errors["tahun"] = "Tahun harus 4 digit angka (1970 – $tahunMaks).";
    }

    if ($stok === "" || !ctype_digit($stok)) {
        $errors["stok"] = "Stok harus berupa bilangan bulat ≥ 0.";
    }

    if (count($errors) === 0) {
        $st = $pdo->prepare(
            "INSERT INTO komponen (nama, merk, tahun, stok) 
             VALUES (:nama, :merk, :tahun, :stok)"
        );
        $st->execute([
            "nama"  => $nama,
            "merk"  => $merk,
            "tahun" => (int)$tahun,
            "stok"  => (int)$stok,
        ]);

        // Pola PRG (Post-Redirect-Get)
        header("Location: index.php?sukses=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Komponen — Inventaris Lab</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="max-w-lg mx-auto px-4 py-12">
        <!-- Tombol Kembali -->
        <div class="mb-4">
            <a href="index.php" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-slate-900 transition">
                ← Kembali ke Katalog
            </a>
        </div>

        <!-- Card Form -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-sm">
            <div class="mb-6">
                <h1 class="text-xl font-bold text-slate-900">Tambah Komponen Baru</h1>
                <p class="text-sm text-slate-500 mt-1">Masukkan detail modul sensor atau mikrokontroler ke inventaris.</p>
            </div>

            <form method="POST" class="space-y-4">
                <div>
                    <label for="nama" class="block text-xs font-medium text-slate-600 mb-1">Nama Komponen</label>
                    <input type="text" id="nama" name="nama" value="<?= e($nama) ?>"
                           placeholder="Contoh: KY-015 DHT11 Temp & Humidity Sensor"
                           class="w-full px-3 py-2 border <?= isset($errors['nama']) ? 'border-red-400 focus:ring-red-500' : 'border-slate-300 focus:ring-slate-900' ?> rounded-lg text-sm focus:outline-none focus:ring-2">
                    <?php if (isset($errors['nama'])): ?>
                        <p class="text-xs text-red-600 mt-1"><?= e($errors['nama']) ?></p>
                    <?php endif; ?>
                </div>

                <div>
                    <label for="merk" class="block text-xs font-medium text-slate-600 mb-1">Merk / Pabrikan</label>
                    <input type="text" id="merk" name="merk" value="<?= e($merk) ?>"
                           placeholder="Contoh: Keyes, Espressif, Generic"
                           class="w-full px-3 py-2 border <?= isset($errors['merk']) ? 'border-red-400 focus:ring-red-500' : 'border-slate-300 focus:ring-slate-900' ?> rounded-lg text-sm focus:outline-none focus:ring-2">
                    <?php if (isset($errors['merk'])): ?>
                        <p class="text-xs text-red-600 mt-1"><?= e($errors['merk']) ?></p>
                    <?php endif; ?>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="tahun" class="block text-xs font-medium text-slate-600 mb-1">Tahun Masuk</label>
                        <input type="number" id="tahun" name="tahun" value="<?= e($tahun) ?>" placeholder="2026"
                               class="w-full px-3 py-2 border <?= isset($errors['tahun']) ? 'border-red-400 focus:ring-red-500' : 'border-slate-300 focus:ring-slate-900' ?> rounded-lg text-sm focus:outline-none focus:ring-2">
                        <?php if (isset($errors['tahun'])): ?>
                            <p class="text-xs text-red-600 mt-1"><?= e($errors['tahun']) ?></p>
                        <?php endif; ?>
                    </div>

                    <div>
                        <label for="stok" class="block text-xs font-medium text-slate-600 mb-1">Stok Awal</label>
                        <input type="number" id="stok" name="stok" value="<?= e($stok) ?>" placeholder="0"
                               class="w-full px-3 py-2 border <?= isset($errors['stok']) ? 'border-red-400 focus:ring-red-500' : 'border-slate-300 focus:ring-slate-900' ?> rounded-lg text-sm focus:outline-none focus:ring-2">
                        <?php if (isset($errors['stok'])): ?>
                            <p class="text-xs text-red-600 mt-1"><?= e($errors['stok']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="pt-4 mt-2 border-t border-slate-100 flex items-center justify-end gap-2">
                    <a href="index.php" class="border border-slate-300 hover:bg-slate-100 text-slate-700 text-sm font-medium px-4 py-2 rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                        Simpan Komponen
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>