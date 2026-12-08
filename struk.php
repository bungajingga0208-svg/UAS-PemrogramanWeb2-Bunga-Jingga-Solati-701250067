<?php

session_start();

require_once 'config/database.php';

// Memeriksa ID pesanan
if (!isset($_SESSION['id_pesanan'])) {
    die("Tidak ada data pesanan. Silakan melakukan pemesanan terlebih dahulu.");
}

$idPesanan = $_SESSION['id_pesanan'];

// Mengambil data pesanan
$query = $koneksi->prepare(
    "SELECT * FROM pesanan WHERE id = ?"
);

$query->execute([$idPesanan]);

$dataPesanan = $query->fetch(PDO::FETCH_ASSOC);

if (!$dataPesanan) {
    die("Data pesanan tidak ditemukan.");
}

// Mengambil detail pesanan
$queryDetail = $koneksi->prepare(
    "SELECT makanan.nama_makanan,
            makanan.harga,
            detail_pesanan.jumlah,
            detail_pesanan.subtotal
     FROM detail_pesanan
     JOIN makanan
     ON detail_pesanan.makanan_id = makanan.id
     WHERE detail_pesanan.pesanan_id = ?"
);

$queryDetail->execute([$idPesanan]);

$detailPesanan = $queryDetail->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Struk Pembayaran - FoodOrder</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="container mt-5 mb-5">

    <div class="card shadow mx-auto" style="max-width: 650px;">

        <div class="card-header bg-success text-white text-center p-4">
            <h3 class="fw-bold">FoodOrder</h3>
            <p class="mb-0">Struk Pembayaran</p>
        </div>

        <div class="card-body p-4">

            <h5 class="mb-3">Informasi Pelanggan</h5>

            <p>
                Nama:
                <strong>
                    <?= htmlspecialchars($dataPesanan['nama_pelanggan']) ?>
                </strong>
            </p>

            <p>
                Nomor Pesanan:
                <strong>
                    <?= htmlspecialchars($dataPesanan['id']) ?>
                </strong>
            </p>

            <p>
                Tanggal:
                <?= htmlspecialchars($dataPesanan['tanggal']) ?>
            </p>

            <hr>

            <h5 class="mb-3">Rincian Pesanan</h5>

            <div class="table-responsive">
                <table class="table table-bordered">

                    <thead class="table-success">
                        <tr>
                            <th>Makanan</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($detailPesanan as $item): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($item['nama_makanan']) ?>
                            </td>

                            <td>
                                Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($item['jumlah']) ?>
                            </td>

                            <td>
                                Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>
            </div>

            <div class="text-end mt-4">

                <h5>Total Pembayaran</h5>

                <h3 class="text-success fw-bold">
                    Rp <?= number_format($dataPesanan['total_harga'], 0, ',', '.') ?>
                </h3>

            </div>

            <hr>

            <div class="text-center mt-4">

                <h5 class="text-success">
                    Terima kasih telah memesan!
                </h5>

                <p class="text-muted">
                    Selamat menikmati makanan Anda.
                </p>

                <button onclick="window.print()"
                        class="btn btn-success">
                    Cetak Struk
                </button>

                <a href="index.php"
                   class="btn btn-secondary">
                    Kembali ke Menu
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>