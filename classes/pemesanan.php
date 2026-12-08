<?php

class Pemesanan {

    // Property dengan encapsulation
    private $db;

    // Constructor
    public function __construct($koneksi) {
        $this->db = $koneksi;
    }

    // Method 1: Mengambil daftar makanan
    public function tampilkanMakanan() {

        $query = "SELECT * FROM makanan ORDER BY id ASC";

        $hasil = $this->db->query($query);

        return $hasil->fetchAll(PDO::FETCH_ASSOC);
    }

    // Method 2: Menghitung subtotal
    public function hitungSubtotal($harga, $jumlah) {

        return $harga * $jumlah;
    }

    // Method 3: Validasi pesanan
    public function validasiPesanan($nama, $jumlah) {

        if (empty(trim($nama))) {
            return "Nama pelanggan wajib diisi";
        }

        if ($jumlah <= 0) {
            return "Jumlah pesanan harus lebih dari 0";
        }

        return "valid";
    }

    // Method 4: Menghitung total harga
    public function hitungTotal($daftarPesanan) {

        $total = 0;

        foreach ($daftarPesanan as $pesanan) {
            $total += $pesanan['subtotal'];
        }

        return $total;
    }

}

?>