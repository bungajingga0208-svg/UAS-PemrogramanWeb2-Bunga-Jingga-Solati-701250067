<?php

require_once 'config/database.php';
require_once 'classes/Pemesanan.php';

// Membuat object
$pesanan = new Pemesanan($koneksi);

// Mengambil data dari form
$nama = trim($_POST['nama_pelanggan'] ?? '');
$jumlahPesanan = $_POST['jumlah'] ?? [];

// Validasi nama pelanggan
if (empty($nama)) {
    die("Nama pelanggan wajib diisi!");
}

// Menyiapkan daftar pesanan
$daftarPesanan = [];
$adaPesanan = false;

foreach ($jumlahPesanan as $id => $jumlah) {

    $id = (int) $id;
    $jumlah = (int) $jumlah;

    // Percabangan validasi
    if ($jumlah < 0) {
        die("Jumlah pesanan tidak valid!");
    }

    if ($jumlah > 0) {

        $adaPesanan = true;

        // Mengambil data makanan
        $stmt = $koneksi->prepare(
            "SELECT * FROM makanan WHERE id = ?"
        );

        $stmt->execute([$id]);

        $makanan = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$makanan) {
            die("Data makanan tidak ditemukan!");
        }

        // Menghitung subtotal
        $subtotal = $pesanan->hitungSubtotal(
            $makanan['harga'],
            $jumlah
        );

        $daftarPesanan[] = [
            'id' => $makanan['id'],
            'nama' => $makanan['nama_makanan'],
            'harga' => $makanan['harga'],
            'jumlah' => $jumlah,
            'subtotal' => $subtotal
        ];
    }
}

// Memeriksa apakah ada makanan yang dipilih
if (!$adaPesanan) {
    die("Silakan pilih minimal satu makanan!");
}

// Menghitung total harga
$total = $pesanan->hitungTotal($daftarPesanan);

// Menyimpan transaksi
try {

    $koneksi->beginTransaction();

    // Simpan pesanan utama
    $stmt = $koneksi->prepare(
        "INSERT INTO pesanan (nama_pelanggan, total_harga)
         VALUES (?, ?)"
    );

    $stmt->execute([$nama, $total]);

    // Mengambil ID pesanan
    $idPesanan = $koneksi->lastInsertId();

    // Menyimpan detail pesanan
    $stmtDetail = $koneksi->prepare(
        "INSERT INTO detail_pesanan
        (pesanan_id, makanan_id, jumlah, subtotal)
        VALUES (?, ?, ?, ?)"
    );

    foreach ($daftarPesanan as $item) {

        $stmtDetail->execute([
            $idPesanan,
            $item['id'],
            $item['jumlah'],
            $item['subtotal']
        ]);
    }

    $koneksi->commit();

    // Menyimpan data untuk halaman struk
    session_start();

    $_SESSION['id_pesanan'] = $idPesanan;

    header("Location: struk.php");
    exit;

} catch (Exception $e) {

    if ($koneksi->inTransaction()) {
        $koneksi->rollBack();
    }

    die("Pesanan gagal disimpan: " . $e->getMessage());
}

?>