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

// Aksi yang tidak butuh kode produk
$aksiTanpaKode = ["kosongkan", "checkout"];

// Kode produk harus benar-benar ada (kecuali aksi tanpa kode)
if (!in_array($aksi, $aksiTanpaKode, true) && !isset($produk[$kode])) {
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
        // Tantangan 2: Checkout -> nota, kosongkan keranjang, PRG
        if (count($keranjang) === 0) {
            aturFlash("Keranjang masih kosong.", "gagal");
            break;
        }
        $rincian = hitungKeranjang($keranjang, $produk);
        $_SESSION["nota"] = [
            "nomor" => "INV-" . date("Ymd-His"),
            "waktu" => date("d-m-Y H:i:s"),
            "pembeli" => $_SESSION["pengguna"]["nama"],
            "rincian" => $rincian,
        ];
        $_SESSION["keranjang"] = [];
        aturFlash("Checkout berhasil. Terima kasih sudah berbelanja!");
        pindahKe("nota.php");
        break;

    default:
        aturFlash("Aksi tidak dikenal.", "gagal");
        break;
}

$_SESSION["keranjang"] = $keranjang;
pindahKe("keranjang.php");
