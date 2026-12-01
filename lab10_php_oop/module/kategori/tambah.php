<?php
if (!defined("BASE_URL")) { http_response_code(403); exit("Akses langsung tidak diizinkan."); }
require_once __DIR__ . "/_form.php";

$db = new Database();
$values = ["nama" => ""];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values["nama"] = postString("nama");
    $errors = kategoriValidasi($values["nama"], $db);

    if (!$errors) {
        if ($db->insert("kategori", ["nama" => $values["nama"]])) {
            flash("Kategori berhasil ditambahkan.");
            redirect("kategori/index");
        }
        $errors["_form"] = "Kategori gagal disimpan.";
    }
}

$form = kategoriForm(BASE_URL . "/kategori/tambah", "Simpan Kategori", $values, $errors);
?>
<h2>Tambah Kategori</h2>
<?php if ($errors): ?>
    <div class="alert alert-error"><?= e($errors["_form"] ?? "Periksa kembali isian form di bawah ini.") ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/kategori/index">&laquo; Kembali ke daftar</a></p>
