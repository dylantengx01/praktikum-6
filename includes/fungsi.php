<?php
// ============================================
// FUNGSI UMUM
// ============================================

// Escape output agar aman dari XSS
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

// Format angka menjadi Rupiah: 155250 -> "Rp 155.250"
function formatRupiah(int $angka): string
{
    return "Rp " . number_format($angka, 0, ",", ".");
}

// Harga satuan setelah diskon produk (persen)
function hargaSetelahDiskon(int $harga, int $diskonPersen): int
{
    return (int) round($harga * (100 - $diskonPersen) / 100);
}

// Diskon belanja: total >= Rp 100.000 mendapat potongan 10%
function diskonBelanja(int $totalBelanja): int
{
    return $totalBelanja >= 100000 ? (int) round($totalBelanja * 0.10) : 0;
}

// Menghitung rincian keranjang: baris, total belanja, potongan, total bayar
function hitungKeranjang(array $keranjang, array $produk): array
{
    $baris = [];
    $totalBelanja = 0;
    foreach ($keranjang as $kode => $jumlah) {
        if (!isset($produk[$kode])) {
            continue; // produk sudah tidak ada di katalog
        }
        $hargaAkhir = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]);
        $subtotal = $hargaAkhir * $jumlah;
        $totalBelanja += $subtotal;
        $baris[$kode] = [
            "nama"     => $produk[$kode]["nama"],
            "ikon"     => $produk[$kode]["ikon"],
            "harga"    => $hargaAkhir,
            "jumlah"   => $jumlah,
            "subtotal" => $subtotal,
        ];
    }
    $potongan = diskonBelanja($totalBelanja);
    return [
        "baris"        => $baris,
        "totalBelanja" => $totalBelanja,
        "potongan"     => $potongan,
        "totalBayar"   => $totalBelanja - $potongan,
    ];
}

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
function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        aturFlash("Silakan login terlebih dahulu.", "gagal");
        pindahKe("login.php");
    }
}

// Menghitung jumlah seluruh barang di keranjang
function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}
