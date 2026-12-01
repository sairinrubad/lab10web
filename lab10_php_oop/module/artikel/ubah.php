<?php
if (!defined("BASE_URL")) { http_response_code(403); exit("Akses langsung tidak diizinkan."); }
require_once __DIR__ . "/_form.php";

$id = (int)($_GET["id"] ?? 0);
$db = new Database();
$row = $id > 0 ? $db->find("artikel", $id) : null;

if (!$row) {
    http_response_code(404);
    echo "<h2>404 - Artikel tidak ditemukan</h2>";
    echo '<p><a href="' . BASE_URL . '/artikel/index">&laquo; Kembali ke daftar</a></p>';
    return;
}

$values = [
    "judul"       => $row["judul"],
    "kategori_id" => (string)$row["kategori_id"],
    "status"      => $row["status"],
    "tag"         => $row["tag"] === "" ? [] : explode(",", $row["tag"]),
    "isi"         => $row["isi"]
];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $values = artikelInput();
    $errors = artikelValidasi($values, $db);

    if (!$errors) {
        $ok = $db->update("artikel", [
            "judul"       => $values["judul"],
            "kategori_id" => (int)$values["kategori_id"],
            "status"      => $values["status"],
            "tag"         => implode(",", $values["tag"]),
            "isi"         => $values["isi"]
        ], $id);
        if ($ok) {
            flash("Artikel berhasil diperbarui.");
            redirect("artikel/index");
        }
        $errors["_form"] = "Artikel gagal diperbarui.";
    }
}

$form = artikelForm(BASE_URL . "/artikel/ubah?id=" . $id, "Simpan Perubahan", kategoriOpsi($db), $values, $errors);
?>
<h2>Ubah Artikel</h2>
<?php if ($errors): ?>
    <div class="alert alert-error"><?= e($errors["_form"] ?? "Periksa kembali isian form di bawah ini.") ?></div>
<?php endif; ?>
<?php $form->displayForm(); ?>
<p><a href="<?= BASE_URL ?>/artikel/index">&laquo; Kembali ke daftar</a></p>
