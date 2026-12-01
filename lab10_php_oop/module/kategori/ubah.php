<?php
if (!defined("BASE_URL")) { http_response_code(403); exit("Akses langsung tidak diizinkan."); }
require_once __DIR__ . "/_form.php";

$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$row = $id > 0 ? $db->find("kategori", $id) : null;

if (!$row) {
    http_response_code(404);
    echo "<h2>404 - Kategori tidak ditemukan</h2>";
    echo '<p><a href="' . BASE_URL . '/kategori/index">&laquo; Kembali ke daftar</a></p>';
    return;
}

$values = ["nama" => $row["nama"]];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values["nama"] = postString("nama");
    $errors = kategoriValidasi($values["nama"], $db, $id);

    if (!$errors) {
        if ($db->update("kategori", ["nama" => $values["nama"]], $id)) {
            flash("Kategori berhasil diperbarui.");
            redirect("kategori/index");
        }
        $errors["_form"] = "Kategori gagal diperbarui.";
    }
}

$form = kategoriForm(BASE_URL . "/kategori/ubah?id=" . $id, "Simpan Perubahan", $values, $errors);
?>
<h2>Ubah Kategori</h2>
<?php if ($errors): ?>
    <div class="alert alert-error"><?= e($errors["_form"] ?? "Periksa kembali isian form di bawah ini.") ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/kategori/index">&laquo; Kembali ke daftar</a></p>
