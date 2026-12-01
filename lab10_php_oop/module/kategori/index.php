<?php
if (!defined("BASE_URL")) { http_response_code(403); exit("Akses langsung tidak diizinkan."); }

$db = new Database();
$daftar = $db->getKategoriDenganJumlah();
?>
<h2>Daftar Kategori</h2>
<p><a class="btn" href="<?= BASE_URL ?>/kategori/tambah">+ Tambah Kategori</a></p>

<table class="data">
    <thead>
        <tr><th>No</th><th>Nama Kategori</th><th>Jumlah Artikel</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php if (!$daftar): ?>
        <tr><td colspan="4" class="muted">Belum ada kategori.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $i => $k): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($k["nama"]) ?></td>
            <td><?= (int)$k["jumlah"] ?></td>
            <td>
                <a class="btn btn-sm btn-light" href="<?= BASE_URL ?>/kategori/ubah?id=<?= (int)$k["id"] ?>">Ubah</a>
                <form class="inline" method="post" action="<?= BASE_URL ?>/kategori/hapus"
                      onsubmit="return confirm('Hapus kategori ini? Artikel terkait tidak ikut dihapus.');">
                    <input type="hidden" name="id" value="<?= (int)$k["id"] ?>">
                    <button type="submit" class="btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
