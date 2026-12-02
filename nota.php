<?php
// ============================================
// HALAMAN NOTA (hasil checkout, wajib login)
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

$nota = $_SESSION["nota"] ?? null;
if ($nota === null) {
    pindahKe("keranjang.php");
}

$judulHalaman = "Nota";
$halamanAktif = "";
$r = $nota["rincian"];

require __DIR__ . '/includes/header.php';
?>

<h1 class="text-3xl font-bold mb-6">Nota Pembelian</h1>

<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <div class="text-sm text-slate-500 mb-4">
        <p>No. nota: <span class="font-semibold text-slate-700"><?= e($nota["nomor"]) ?></span></p>
        <p>Tanggal: <?= e($nota["waktu"]) ?></p>
        <p>Pembeli: <?= e($nota["pembeli"]) ?></p>
    </div>

    <table class="w-full text-left">
        <tr class="border-b text-sm text-slate-500">
            <th class="py-2">Produk</th>
            <th class="text-center">Jumlah</th>
            <th class="text-right">Subtotal</th>
        </tr>
        <?php foreach ($r["baris"] as $baris): ?>
            <tr class="border-b">
                <td class="py-2"><?= $baris["ikon"] ?> <?= e($baris["nama"]) ?></td>
                <td class="text-center"><?= $baris["jumlah"] ?></td>
                <td class="text-right"><?= formatRupiah($baris["subtotal"]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <div class="mt-4 space-y-1">
        <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($r["totalBelanja"]) ?></span></p>
        <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($r["potongan"]) ?></span></p>
        <p class="flex justify-between text-xl font-bold border-t pt-2"><span>Total bayar</span><span><?= formatRupiah($r["totalBayar"]) ?></span></p>
    </div>

    <a href="index.php" class="inline-block mt-6 text-blue-600 underline">Kembali ke katalog</a>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
