<?php
require_once 'koneksi.php';
require_once 'includes/helper.php';

// 1. Ambil input filter & pencarian dari GET
$q        = trim($_GET['q'] ?? '');
$stokMode = $_GET['stok'] ?? 'semua'; // semua | menipis | habis
$minTahun = trim($_GET['min'] ?? '');
$maxTahun = trim($_GET['max'] ?? '');
$sort     = $_GET['sort'] ?? 'nama_asc';

// 2. Bangun klausa WHERE dinamis dengan prepared statement
$conditions = [];
$params     = [];

if ($q !== '') {
    $conditions[] = "(nama LIKE :q1 OR merk LIKE :q2)";
    $params['q1'] = "%$q%";
    $params['q2'] = "%$q%";
}

if ($stokMode === 'habis') {
    $conditions[] = "stok = 0";
} elseif ($stokMode === 'menipis') {
    $conditions[] = "stok < 3";
}

if ($minTahun !== '' && is_numeric($minTahun)) {
    $conditions[]  = "tahun >= :min";
    $params['min'] = (int)$minTahun;
}

if ($maxTahun !== '' && is_numeric($maxTahun)) {
    $conditions[]  = "tahun <= :max";
    $params['max'] = (int)$maxTahun;
}

$whereSql = count($conditions) > 0 ? "WHERE " . implode(" AND ", $conditions) : "";

// 3. Whitelist ORDER BY (karena nama kolom tidak bisa pakai placeholder PDO)
$orderBySql = match ($sort) {
    'nama_desc'  => "ORDER BY nama DESC",
    'stok_asc'   => "ORDER BY stok ASC",
    'stok_desc'  => "ORDER BY stok DESC",
    'tahun_desc' => "ORDER BY tahun DESC",
    'tahun_asc'  => "ORDER BY tahun ASC",
    default      => "ORDER BY nama ASC",
};

// 4. Eksekusi query utama & query ringkasan
$sql = "SELECT * FROM komponen $whereSql $orderBySql";
$st  = $pdo->prepare($sql);
$st->execute($params);
$daftarKomponen = $st->fetchAll();

$ringkasan = $pdo->query("SELECT COUNT(*) AS total_jenis, COALESCE(SUM(stok), 0) AS total_stok FROM komponen")->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Komponen Lab</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    <div class="max-w-5xl mx-auto px-4 py-10">
        <!-- Header -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Inventaris Komponen Lab</h1>
                <p class="text-sm text-slate-500">Katalog sensor, mikrokontroler, dan modul elektronika.</p>
            </div>
            <a href="tambah.php" class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                + Tambah Komponen
            </a>
        </div>

        <?php if (isset($_GET['sukses'])): ?>
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm px-4 py-3 rounded-lg">
                Komponen baru berhasil ditambahkan ke database.
            </div>
        <?php endif; ?>

        <!-- Ringkasan -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-6">
            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <span class="text-xs text-slate-500">Total Jenis Komponen</span>
                <p class="text-2xl font-bold text-slate-900 mt-0.5"><?= e((string)$ringkasan['total_jenis']) ?> <span class="text-sm font-normal text-slate-500">item</span></p>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <span class="text-xs text-slate-500">Total Seluruh Stok</span>
                <p class="text-2xl font-bold text-slate-900 mt-0.5"><?= e((string)$ringkasan['total_stok']) ?> <span class="text-sm font-normal text-slate-500">pcs</span></p>
            </div>
            <div class="col-span-2 sm:col-span-1 bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
                <span class="text-xs text-slate-500">Ditampilkan Saat Ini</span>
                <p class="text-2xl font-bold text-slate-900 mt-0.5"><?= count($daftarKomponen) ?> <span class="text-sm font-normal text-slate-500">hasil</span></p>
            </div>
        </div>

        <!-- Card Kontrol Pencarian, Filter & Sort -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm mb-6">
            <form method="GET" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <!-- Search LIKE -->
                    <div class="lg:col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Cari Nama / Merk</label>
                        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Ketik kata kunci (misal: KY-001, Keyes)..."
                               class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    </div>

                    <!-- Filter Status Stok -->
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Status Stok</label>
                        <select name="stok" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-slate-900">
                            <option value="semua" <?= $stokMode === 'semua' ? 'selected' : '' ?>>Semua Stok</option>
                            <option value="menipis" <?= $stokMode === 'menipis' ? 'selected' : '' ?>>Stok Menipis (< 3)</option>
                            <option value="habis" <?= $stokMode === 'habis' ? 'selected' : '' ?>>Stok Habis (0)</option>
                        </select>
                    </div>

                    <!-- Urutkan -->
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Urutkan</label>
                        <select name="sort" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-slate-900">
                            <option value="nama_asc" <?= $sort === 'nama_asc' ? 'selected' : '' ?>>Nama (A - Z)</option>
                            <option value="nama_desc" <?= $sort === 'nama_desc' ? 'selected' : '' ?>>Nama (Z - A)</option>
                            <option value="stok_asc" <?= $sort === 'stok_asc' ? 'selected' : '' ?>>Stok Paling Sedikit</option>
                            <option value="stok_desc" <?= $sort === 'stok_desc' ? 'selected' : '' ?>>Stok Paling Banyak</option>
                            <option value="tahun_desc" <?= $sort === 'tahun_desc' ? 'selected' : '' ?>>Tahun Terbaru</option>
                            <option value="tahun_asc" <?= $sort === 'tahun_asc' ? 'selected' : '' ?>>Tahun Terlama</option>
                        </select>
                    </div>
                </div>

                <!-- Baris Bawah: Rentang Tahun & Tombol -->
                <div class="flex flex-wrap items-end justify-between gap-3 pt-2 border-t border-slate-100">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-medium text-slate-600">Rentang Tahun:</span>
                        <input type="number" name="min" value="<?= e($minTahun) ?>" placeholder="Dari (2019)"
                               class="w-28 px-2.5 py-1.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                        <span class="text-slate-400">-</span>
                        <input type="number" name="max" value="<?= e($maxTahun) ?>" placeholder="Sampai (2026)"
                               class="w-32 px-2.5 py-1.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="index.php" class="border border-slate-300 hover:bg-slate-100 text-slate-700 text-sm font-medium px-3.5 py-1.5 rounded-lg transition">
                            Reset
                        </a>
                        <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium px-4 py-1.5 rounded-lg transition">
                            Terapkan Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Grid Card Hasil -->
        <?php if (count($daftarKomponen) === 0): ?>
            <div class="bg-white border border-slate-200 rounded-xl p-10 text-center text-slate-500">
                Tidak ada komponen yang cocok dengan kriteria pencarian atau filter.
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($daftarKomponen as $item): ?>
                    <?php
                        $stok = (int)$item['stok'];
                        $badgeClass = $stok === 0
                            ? 'bg-red-100 text-red-700'
                            : ($stok < 3 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700');
                    ?>
                    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="text-xs font-mono text-slate-400">#<?= e((string)$item['id']) ?></span>
                                <span class="text-xs font-medium px-2.5 py-0.5 rounded-full <?= $badgeClass ?>">
                                    <?= $stok === 0 ? 'Stok Habis' : 'Stok: ' . e((string)$stok) ?>
                                </span>
                            </div>
                            <h2 class="font-semibold text-slate-900 leading-snug"><?= e($item['nama']) ?></h2>
                            <p class="text-sm text-slate-500 mt-1"><?= e($item['merk']) ?></p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500">Tahun <?= e((string)$item['tahun']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>