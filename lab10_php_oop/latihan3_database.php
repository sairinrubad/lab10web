<?php
// Latihan 3 - Class Database: koneksi, baca, insert, dan delete (prepared statement)
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';

function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

$pesan = "";
$tipe = "success";

try {
    $db = new Database();
    $koneksi = "Koneksi database berhasil.";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["hapus_id"])) {
            $pesan = $db->deleteUser((int)$_POST["hapus_id"]) ? "Data berhasil dihapus." : "Data gagal dihapus.";
        } else {
            $nama  = is_string($_POST["nama"] ?? null) ? trim($_POST["nama"]) : "";
            $email = is_string($_POST["email"] ?? null) ? trim($_POST["email"]) : "";
            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $pesan = "Nama wajib diisi dan email harus valid.";
                $tipe = "error";
            } else {
                try {
                    $pesan = $db->insertUser($nama, $email) ? "Data berhasil disimpan." : "Data gagal disimpan.";
                } catch (mysqli_sql_exception $ex) {
                    // contoh: email duplikat (kolom email UNIQUE)
                    $pesan = "Data gagal disimpan. Email mungkin sudah terdaftar.";
                    $tipe = "error";
                }
            }
        }
    }
    $users = $db->getAllUsers();
} catch (RuntimeException $ex) {
    $koneksi = $ex->getMessage();
    $users = [];
    $tipe = "error";
}

$form = new Form("", "Simpan User");
$form->addField("nama", "Nama", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Latihan 3 - Class Database</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="plain">
<div class="container">
<h2>Latihan 3 - Class Database</h2>
<p><strong>Status:</strong> <?= e($koneksi) ?></p>
<?php if ($pesan !== ""): ?>
    <div class="alert alert-<?= $tipe ?>"><?= e($pesan) ?></div>
<?php endif; ?>

<h3>Tambah user (insert)</h3>
<?php $form->displayForm(); ?>

<h3>Daftar user (getAllUsers)</h3>
<table class="data">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td>
        <td><?= e($u["nama"]) ?></td>
        <td><?= e($u["email"]) ?></td>
        <td>
            <form class="inline" method="post" onsubmit="return confirm('Hapus user ini?');">
                <input type="hidden" name="hapus_id" value="<?= (int)$u["id"] ?>">
                <button type="submit" class="btn-sm btn-danger">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</div>
</body>
</html>
