<?php
// Latihan Pengayaan A - class Produk
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = max(0, (int)$harga);
        $this->stok = max(0, (int)$stok);
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) {
            $this->harga = (int)$hargaBaru;
        }
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += (int)$jumlah;
        }
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . $this->stok . " unit";
    }
}

$p1 = new Produk("P001", "Keyboard Mekanik", 450000, 10);
$p2 = new Produk("P002", "Mouse Wireless", 150000, 25);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Class Produk</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="plain">
<div class="container">
<h2>Pengayaan A - Class Produk</h2>

<h3>Data awal</h3>
<div class="card"><?php $p1->tampilkanInfo(); ?></div>
<div class="card"><?php $p2->tampilkanInfo(); ?></div>

<?php $p1->ubahHarga(475000); $p1->tambahStok(5); ?>
<h3>Setelah ubahHarga(475000) dan tambahStok(5) pada produk pertama</h3>
<div class="card"><?php $p1->tampilkanInfo(); ?></div>
<div class="card"><?php $p2->tampilkanInfo(); ?></div>
</div>
</body>
</html>
