<?php
// Latihan 2 - Pengembangan Form: tanggal lahir (date), required, nilai default
require_once __DIR__ . '/class/Form.php';

$form = new Form("latihan2_terima.php", "Kirim Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
], ["required" => true, "default" => "L"]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen",
    "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"
], ["default" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["default" => "Tuliskan alamat lengkap di sini"]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 2 - Pengembangan Form</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="plain">
<div class="container">
<h2>Latihan 2 - Pengembangan Form</h2>
<p class="muted">Field bertanda <span class="req">*</span> wajib diisi.</p>
<?php $form->displayForm(); ?>
</div>
</body>
</html>
