<?php
// Latihan 1 - Class dan Object
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi);
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mhs1 = new Mahasiswa("312510134", "Sairin bin Rubad", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510201", "Budi Santoso", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510315", "Citra Lestari", "Teknik Informatika");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 1 - Class Mahasiswa</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="plain">
<div class="container">
<h2>Latihan 1 - Class Mahasiswa</h2>

<h3>Data awal tiga object</h3>
<div class="card"><?php $mhs1->tampilkanData(); ?></div>
<div class="card"><?php $mhs2->tampilkanData(); ?></div>
<div class="card"><?php $mhs3->tampilkanData(); ?></div>

<?php $mhs2->ubahProgramStudi("Teknik Industri"); ?>
<h3>Setelah ubahProgramStudi() hanya pada object kedua</h3>
<div class="card"><?php $mhs1->tampilkanData(); ?></div>
<div class="card"><?php $mhs2->tampilkanData(); ?></div>
<div class="card"><?php $mhs3->tampilkanData(); ?></div>
<p class="muted">Hanya object kedua yang berubah, sehingga terbukti setiap object bersifat independen.</p>
</div>
</body>
</html>
