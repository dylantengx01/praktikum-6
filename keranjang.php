<?php
// ============================================
// HALAMAN KERANJANG (wajib login)
// ============================================
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

$judulHalaman = "Keranjang";
$halamanAktif = "keranjang.php";

$keranjang = $_SESSION["keranjang"] ?? [];
$rincian = hitungKeranjang($keranjang, $produk);
$jumlahJenis = count($rincian["baris"]);   // Tantangan 1: banyaknya jenis produk

require __DIR__ . '/includes/header.php';
?>

<h1 class="text-3xl font-bold mb-6">Keranjang Belanja</h1>

<?php if ($jumlahJenis === 0): ?>
    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <p class="mb-3">Keranjang masih kosong.</p>
        <a href="index.php" class="text-blue-600 underline">Lihat katalog</a>
    </div>
<?php else: ?>
    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <p class="text-sm text-slate-500 mb-3">
            <?= $jumlahJenis ?> jenis produk &middot; <?= jumlahDiKeranjang() ?> item
        </p>

        <table class="w-full text-left">
            <tr class="border-b text-sm text-slate-500">
                <th class="py-2">Produk</th>
                <th class="text-center">Jumlah</th>
                <th class="text-right">Subtotal</th>
                <th></th>
            </tr>
            <?php foreach ($rincian["baris"] as $kode => $baris): ?>
                <tr class="border-b">
                    <td class="py-2"><?= $baris["ikon"] ?> <?= e($baris["nama"]) ?></td>
                    <td class="text-center">
                        <form action="keranjang-aksi.php" method="post" class="inline-flex items-center gap-2">
                            <input type="hidden" name="kode" value="<?= e($kode) ?>">
                            <button name="aksi" value="kurangi" class="px-2 bg-slate-200 rounded">-</button>
                            <?= $baris["jumlah"] ?>
                            <button name="aksi" value="tambah" class="px-2 bg-slate-200 rounded">+</button>
                        </form>
                    </td>
                    <td class="text-right"><?= formatRupiah($baris["subtotal"]) ?></td>
                    <td class="text-right">
                        <form action="keranjang-aksi.php" method="post">
                            <input type="hidden" name="kode" value="<?= e($kode) ?>">
                            <button name="aksi" value="hapus" class="text-red-600 text-sm pl-3">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <div class="mt-4 space-y-1">
            <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($rincian["totalBelanja"]) ?></span></p>
            <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($rincian["potongan"]) ?></span></p>
            <p class="flex justify-between text-xl font-bold border-t pt-2"><span>Total bayar</span><span><?= formatRupiah($rincian["totalBayar"]) ?></span></p>
        </div>

        <div class="mt-6 flex items-center justify-between">
            <form action="keranjang-aksi.php" method="post">
                <button name="aksi" value="kosongkan" class="text-sm text-slate-500 underline">Kosongkan keranjang</button>
            </form>
            <form action="keranjang-aksi.php" method="post">
                <button name="aksi" value="checkout" class="bg-green-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-green-700">Checkout</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
