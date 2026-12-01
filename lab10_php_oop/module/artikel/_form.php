<?php
if (!defined("BASE_URL")) { http_response_code(403); exit("Akses langsung tidak diizinkan."); }

// Pilihan yang diizinkan (juga dipakai untuk validasi server-side)
const ARTIKEL_STATUS = ["draft" => "Draft", "publish" => "Publish"];
const ARTIKEL_TAG    = ["PHP" => "PHP", "OOP" => "OOP", "MySQL" => "MySQL", "Web" => "Web"];

// Daftar kategori untuk <select>
function kategoriOpsi(Database $db)
{
    $opsi = ["" => "-- Pilih kategori --"];
    foreach ($db->all("kategori", "nama ASC") as $k) {
        $opsi[$k["id"]] = $k["nama"];
    }
    return $opsi;
}

// Membangun form artikel menggunakan class Form
function artikelForm($action, $submit, array $kategoriOpsi, array $values = [], array $errors = [])
{
    $form = new Form($action, $submit);
    $form->addField("judul", "Judul", "text", [], ["required" => true, "placeholder" => "Judul artikel"]);
    $form->addField("kategori_id", "Kategori", "select", $kategoriOpsi, ["required" => true]);
    $form->addField("status", "Status", "radio", ARTIKEL_STATUS, ["required" => true, "default" => "draft"]);
    $form->addField("tag", "Tag", "checkbox", ARTIKEL_TAG);
    $form->addField("isi", "Isi Artikel", "textarea", [], ["required" => true]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

function postString($key)
{
    $v = $_POST[$key] ?? "";
    return is_string($v) ? trim($v) : "";
}

// Membaca input POST dan menormalkannya
function artikelInput()
{
    $tag = $_POST["tag"] ?? [];
    if (!is_array($tag)) {
        $tag = [];
    }
    $tag = array_values(array_intersect(array_keys(ARTIKEL_TAG), array_map("strval", array_filter($tag, "is_scalar"))));

    return [
        "judul"       => postString("judul"),
        "kategori_id" => postString("kategori_id"),
        "status"      => postString("status"),
        "tag"         => $tag,
        "isi"         => postString("isi")
    ];
}

// Validasi server-side; mengembalikan array pesan kesalahan per field
function artikelValidasi(array $in, Database $db)
{
    $err = [];
    if ($in["judul"] === "") {
        $err["judul"] = "Judul wajib diisi.";
    } elseif (mb_strlen($in["judul"]) > 150) {
        $err["judul"] = "Judul maksimal 150 karakter.";
    }
    if (!ctype_digit($in["kategori_id"]) || !$db->find("kategori", (int)$in["kategori_id"])) {
        $err["kategori_id"] = "Pilih kategori yang valid.";
    }
    if (!array_key_exists($in["status"], ARTIKEL_STATUS)) {
        $err["status"] = "Pilih status artikel.";
    }
    if ($in["isi"] === "") {
        $err["isi"] = "Isi artikel wajib diisi.";
    } elseif (mb_strlen($in["isi"]) < 10) {
        $err["isi"] = "Isi artikel minimal 10 karakter.";
    }
    return $err;
}
