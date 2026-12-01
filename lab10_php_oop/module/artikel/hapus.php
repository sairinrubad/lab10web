<?php
if (!defined("BASE_URL")) { http_response_code(403); exit("Akses langsung tidak diizinkan."); }

// Penghapusan hanya diterima lewat POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("artikel/index");
}

$id = (int)($_POST["id"] ?? 0);
$db = new Database();

if ($id > 0 && $db->find("artikel", $id) && $db->delete("artikel", $id)) {
    flash("Artikel berhasil dihapus.");
} else {
    flash("Artikel tidak ditemukan atau gagal dihapus.", "error");
}
redirect("artikel/index");
