<?php
if (!defined("BASE_URL")) { http_response_code(403); exit("Akses langsung tidak diizinkan."); }

// Penghapusan hanya diterima lewat POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("kategori/index");
}

$id = (int)($_POST["id"] ?? 0);
$db = new Database();

// Artikel yang memakai kategori ini otomatis menjadi tanpa kategori (ON DELETE SET NULL)
if ($id > 0 && $db->find("kategori", $id) && $db->delete("kategori", $id)) {
    flash("Kategori berhasil dihapus.");
} else {
    flash("Kategori tidak ditemukan atau gagal dihapus.", "error");
}
redirect("kategori/index");
