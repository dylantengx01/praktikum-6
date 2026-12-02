<?php
// ============================================
// DATA TOKO: nama toko, produk, dan pengguna
// ============================================
$namaToko = "Bale Laptop";

// Katalog produk: kode => data produk
$produk = [
    "laptop1" => [
        "nama"   => "ASUS VivoBook 15 X1502ZA (2022)",
        "harga"  => 8500000,
        "diskon" => 5,
        "stok"   => 12,
        "ikon"   => "💻",
    ],
    "laptop2" => [
        "nama"   => "Lenovo IdeaPad Slim 3 (2023)",
        "harga"  => 7800000,
        "diskon" => 0,
        "stok"   => 15,
        "ikon"   => "💻",
    ],
    "laptop3" => [
        "nama"   => "Acer Aspire 5 A514 (2022)",
        "harga"  => 9200000,
        "diskon" => 10,
        "stok"   => 8,
        "ikon"   => "💻",
    ],
    "laptop4" => [
        "nama"   => "HP Pavilion 14 (2021)",
        "harga"  => 10500000,
        "diskon" => 5,
        "stok"   => 6,
        "ikon"   => "💻",
    ],
    "laptop5" => [
        "nama"   => "MSI Modern 14 (2023)",
        "harga"  => 11500000,
        "diskon" => 0,
        "stok"   => 5,
        "ikon"   => "💻",
    ],
    "laptop6" => [
        "nama"   => "Dell Inspiron 14 5430 (2023)",
        "harga"  => 13500000,
        "diskon" => 8,
        "stok"   => 0,
        "ikon"   => "💻",
    ],
    "aio1" => [
        "nama"   => "HP All-in-One 24-df (2021)",
        "harga"  => 9500000,
        "diskon" => 5,
        "stok"   => 7,
        "ikon"   => "🖥️",
    ],
    "aio2" => [
        "nama"   => "Lenovo IdeaCentre AIO 3 (2022)",
        "harga"  => 11000000,
        "diskon" => 10,
        "stok"   => 4,
        "ikon"   => "🖥️",
    ],
    "aio3" => [
        "nama"   => "ASUS ExpertCenter E5 AiO (2023)",
        "harga"  => 14500000,
        "diskon" => 0,
        "stok"   => 3,
        "ikon"   => "🖥️",
    ],
];

// Data pengguna: password disimpan dalam bentuk HASH, bukan teks asli.
// Akun latihan (password contoh, BUKAN password pribadi):
//   admin / rahasia123
//   ayu   / pembeli123
//   egard / egard123
$pengguna = [
    "admin" => [
        "nama"     => "Admin Toko",
        "password" => '$2y$10$V0FZRYcdgxyF.6.3vbn0AuprbjuKZoIgxG4sPjOFLXXkDmFtik2lS',
    ],
    "dylan" => [
        "nama"     => "Dylan Ganteng",
        "password" => '$2y$10$NChEiXzR8BDUHflOQ.8ZAu2OofCG480OGGc7dO6Lqy5cxXCHtTNge',
    ],
];
