<?php
require_once 'config/database.php';
require_once 'classes/Pemesanan.php';

// Membuat object
$pesanan = new Pemesanan($koneksi);

// Mengambil daftar makanan
$daftarMakanan = $pesanan->tampilkanMakanan();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodOrder - Pemesanan Makanan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS Sendiri -->
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            FoodOrder
        </a>

        <span class="text-white">
            Sistem Pemesanan Makanan
        </span>
    </div>
</nav>

<!-- Header -->
<div class="container mt-4">
    <div class="hero-food">
        <div class="hero-content">
            <span class="hero-label">WELCOME TO FOODORDER</span>
            <h1>Lezatnya Makanan,<br>
                Bahagianya Setiap Hari!</h1>
            <p>
                Nikmati berbagai pilihan makanan dan minuman
                favoritmu. Pesan sekarang dengan mudah!
            </p>
            <a href="#menu" class="btn btn-success">
                Lihat Menu
            </a>
        </div>

        <div class="hero-image">
            <img src="images/nasi-goreng.jpeg"
                 alt="Nasi Goreng">
        </div>
    </div>
</div>

<!-- Daftar Menu -->
<div class="container mt-4 mb-5" id="menu">

    <h3 class="mb-3">Daftar Menu</h3>

    <form action="proses.php" method="POST">

        <!-- Nama Pelanggan -->
        <div class="mb-4">
            <label class="form-label fw-bold">
                Nama Pelanggan
            </label>

            <input type="text"
                   name="nama_pelanggan"
                   class="form-control"
                   placeholder="Masukkan nama Anda"
                   required>
        </div>

        <div class="row">

            <?php foreach ($daftarMakanan as $makanan): ?>

                <?php
switch ($makanan['kategori']) {
    case 'Makanan':
        $labelKategori = 'Menu Makanan';
        break;

    case 'Minuman':
        $labelKategori = 'Menu Minuman';
        break;

    default:
        $labelKategori = 'Menu Lainnya';
}
?>

            <div class="col-md-4 mb-4">

                <div class="card h-100 shadow-sm">
<img
    src="images/<?= htmlspecialchars($makanan['gambar']) ?>"
    class="card-img-top"
    alt="<?= htmlspecialchars($makanan['nama_makanan']) ?>"
    style="height: 190px; object-fit: cover;"
>
<div class="card-body">

                        <span class="badge bg-success mb-2">
                            <?= htmlspecialchars($labelKategori) ?>
                        </span>

                        <h5 class="card-title">
                            <?= htmlspecialchars($makanan['nama_makanan']) ?>
                        </h5>

                        <p class="text-success fw-bold">
                            Rp <?= number_format($makanan['harga'], 0, ',', '.') ?>
                        </p>

                        <label class="form-label">
                            Jumlah Pesanan
                        </label>

                        <input type="number"
                               name="jumlah[<?= $makanan['id'] ?>]"
                               class="form-control"
                               min="0"
                               value="0">

                    </div>

                </div>

            </div>

            <?php endforeach; ?>

        </div>

        <!-- Tombol Pesan -->
        <div class="text-center mt-3">

            <button type="submit" class="btn btn-success btn-lg">
                Pesan Sekarang
            </button>

            <button type="reset" class="btn btn-secondary btn-lg">
                Reset
            </button>

        </div>

    </form>

</div>

<!-- Footer -->
<footer class="bg-success text-white text-center p-3">
    <p class="mb-0">
        &copy; 2026 FoodOrder - Sistem Pemesanan Makanan
    </p>
</footer>

</body>
</html>