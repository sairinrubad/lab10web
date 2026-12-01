<?php
class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}

echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Class Mobil</title>'
   . '<link rel="stylesheet" href="assets/style.css"></head><body class="plain"><div class="container">';
echo "<h2>Praktik Class Mobil</h2>";

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);

echo "<h3>Mobil pertama</h3><div class='card'>";
$mobilA->tampilkanInfo();
echo "</div>";

$mobilA->gantiWarna("Merah");
echo "<h3>Mobil pertama setelah ganti warna</h3><div class='card'>";
$mobilA->tampilkanInfo();
echo "</div>";

echo "<h3>Mobil kedua</h3><div class='card'>";
$mobilB->tampilkanInfo();
echo "</div>";

echo "<p class='muted'>\$mobilA dan \$mobilB adalah dua object berbeda; mengubah warna \$mobilA tidak mengubah \$mobilB.</p>";
echo "</div></body></html>";
?>
