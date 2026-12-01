<?php
// Integrasi class Form + class Database (bagian 6 modul)
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan = "";
$tipe = "success";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
    $email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan email harus valid.";
        $tipe = "error";
    } else {
        try {
            $db = new Database();
            $pesan = $db->insertUser($nama, $email)
                ? "Data berhasil disimpan." : "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
            $tipe = "error";
        }
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Tambah Pengguna</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="plain">
<div class="container">
<h2>Form Input User (OOP)</h2>
<?php if ($pesan !== ""): ?>
    <div class="alert alert-<?= $tipe ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
</div>
</body>
</html>
