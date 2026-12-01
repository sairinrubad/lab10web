<?php
/**
 * index.php - Front Controller / Router
 * Semua request masuk lewat file ini (lihat .htaccess).
 */
ob_start();            // buffer output agar header() / redirect tetap bisa dipakai di module
session_start();

require_once __DIR__ . "/config.php";
define("BASE_URL", $config["base_url"]);

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

/* ---------- Fungsi bantu ---------- */

// Escape output HTML
function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Flash message: flash("teks") menyimpan, flash() mengambil lalu menghapus
function flash($msg = null, $type = "success")
{
    if ($msg !== null) {
        $_SESSION["flash"] = ["msg" => $msg, "type" => $type];
        return null;
    }
    if (isset($_SESSION["flash"])) {
        $f = $_SESSION["flash"];
        unset($_SESSION["flash"]);
        return $f;
    }
    return null;
}

function redirect($path)
{
    header("Location: " . BASE_URL . "/" . ltrim($path, "/"));
    exit;
}

/* ---------- Routing ---------- */

$path     = $_SERVER["PATH_INFO"] ?? "";
$segments = array_values(array_filter(explode("/", trim($path, "/")), "strlen"));
$module   = strtolower($segments[0] ?? "artikel");
$page     = strtolower($segments[1] ?? "index");

// Whitelist route: hanya route terdaftar yang boleh dimuat
$routes = [
    "artikel/index"   => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"  => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"    => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"   => __DIR__ . "/module/artikel/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
    "kategori/hapus"  => __DIR__ . "/module/kategori/hapus.php"
];

$routeKey = $module . "/" . $page;

include __DIR__ . "/template/header.php";

if ($f = flash()) {
    echo '<div class="alert alert-' . e($f["type"]) . '">' . e($f["msg"]) . '</div>';
}

if (isset($routes[$routeKey])) {
    try {
        require $routes[$routeKey];
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        http_response_code(500);
        echo "<h2>500 - Terjadi kesalahan pada server</h2>";
    }
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo '<p><a class="btn" href="' . BASE_URL . '/artikel/index">Kembali ke Daftar Artikel</a></p>';
}

include __DIR__ . "/template/footer.php";
ob_end_flush();
?>
