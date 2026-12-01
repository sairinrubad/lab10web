<?php
if (!defined("BASE_URL")) { http_response_code(403); exit("Akses langsung tidak diizinkan."); }
require_once __DIR__ . "/../artikel/_form.php"; // postString()

function kategoriForm($action, $submit, array $values = [], array $errors = [])
{
    $form = new Form($action, $submit);
    $form->addField("nama", "Nama Kategori", "text", [], ["required" => true, "placeholder" => "Contoh: Pemrograman"]);
    $form->setValues($values);
    $form->setErrors($errors);
    return $form;
}

function kategoriValidasi($nama, Database $db, $exceptId = 0)
{
    $err = [];
    if ($nama === "") {
        $err["nama"] = "Nama kategori wajib diisi.";
    } elseif (mb_strlen($nama) > 60) {
        $err["nama"] = "Nama kategori maksimal 60 karakter.";
    } elseif ($db->exists("kategori", "nama", $nama, $exceptId)) {
        $err["nama"] = "Nama kategori sudah digunakan.";
    }
    return $err;
}
