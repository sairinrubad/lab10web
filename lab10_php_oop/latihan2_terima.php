<?php
// Halaman penerima POST: menampilkan kembali data dengan escaping HTML
function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}
function ambil($key)
{
    $v = $_POST[$key] ?? "";
    return is_string($v) ? trim($v) : "";
}

$kirim = ($_SERVER["REQUEST_METHOD"] === "POST");
$hobi = (isset($_POST["hobi"]) && is_array($_POST["hobi"])) ? array_filter($_POST["hobi"], "is_string") : [];
$jk = ["L" => "Laki-laki", "P" => "Perempuan"];
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Hasil Form</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="plain">
<div class="container">
<h2>Data yang Diterima</h2>
<?php if (!$kirim): ?>
    <p>Tidak ada data. Silakan isi <a href="latihan2_form.php">form</a> terlebih dahulu.</p>
<?php else: ?>
    <table class="data">
        <tr><th>Nama</th><td><?= e(ambil("nama")) ?></td></tr>
        <tr><th>Email</th><td><?= e(ambil("email")) ?></td></tr>
        <tr><th>Tanggal Lahir</th><td><?= e(ambil("tanggal_lahir")) ?></td></tr>
        <tr><th>Password</th><td><?= str_repeat("&bull;", strlen(ambil("pass"))) ?> <span class="muted">(disembunyikan)</span></td></tr>
        <tr><th>Jenis Kelamin</th><td><?= e($jk[ambil("jenis_kelamin")] ?? "-") ?></td></tr>
        <tr><th>Agama</th><td><?= e(ambil("agama")) ?></td></tr>
        <tr><th>Hobi</th><td><?= $hobi ? e(implode(", ", $hobi)) : "-" ?></td></tr>
        <tr><th>Alamat</th><td><?= nl2br(e(ambil("alamat"))) ?></td></tr>
    </table>
    <p><a href="latihan2_form.php">&laquo; Kembali ke form</a></p>
<?php endif; ?>
</div>
</body>
</html>
