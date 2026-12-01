<?php
if (!defined("BASE_URL")) { http_response_code(403); exit("Akses langsung tidak diizinkan."); }
require_once __DIR__ . "/_form.php";

$db = new Database();
$values = ["judul" => "", "kategori_id" => "", "status" => "draft", "tag" => [], "isi" => ""];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = artikelInput();
    $errors = artikelValidasi($values, $db);

    if (!$errors) {
        $ok = $db->insert("artikel", [
            "judul"       => $values["judul"],
            "kategori_id" => (int)$values["kategori_id"],
            "status"      => $values["status"],
            "tag"         => implode(",", $values["tag"]),
            "isi"         => $values["isi"]
        ]);
        if ($ok) {
            flash("Artikel berhasil ditambahkan.");
            redirect("artikel/index");
        }
        $errors["_form"] = "Artikel gagal disimpan.";
    }
}

$form = artikelForm(BASE_URL . "/artikel/tambah", "Simpan Artikel", kategoriOpsi($db), $values, $errors);
?>
<h2>Tambah Artikel</h2>
<?php if ($errors): ?>
    <div class="alert alert-error"><?= e($errors["_form"] ?? "Periksa kembali isian form di bawah ini.") ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/artikel/index">&laquo; Kembali ke daftar</a></p>
