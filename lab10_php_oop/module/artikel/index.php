<?php
if (!defined("BASE_URL")) { http_response_code(403); exit("Akses langsung tidak diizinkan."); }

$db = new Database();
$daftar = $db->getArtikel();
?>
<h2>Daftar Artikel</h2>
<p><a class="btn" href="<?= BASE_URL ?>/artikel/tambah">+ Tambah Artikel</a></p>

<table class="data">
    <thead>
        <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Dibuat</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php if (!$daftar): ?>
        <tr><td colspan="7" class="muted">Belum ada artikel.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $i => $a): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($a["judul"]) ?></td>
            <td><?= e($a["kategori"] ?? "-") ?></td>
            <td><span class="badge badge-<?= e($a["status"]) ?>"><?= e(ucfirst($a["status"])) ?></span></td>
            <td>
                <?php foreach (array_filter(explode(",", $a["tag"])) as $t): ?>
                    <span class="tag"><?= e($t) ?></span>
                <?php endforeach; ?>
            </td>
            <td><?= e(date("d-m-Y", strtotime($a["created_at"]))) ?></td>
            <td>
                <a class="btn btn-sm btn-light" href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$a["id"] ?>">Ubah</a>
                <form class="inline" method="post" action="<?= BASE_URL ?>/artikel/hapus"
                      onsubmit="return confirm('Hapus artikel ini?');">
                    <input type="hidden" name="id" value="<?= (int)$a["id"] ?>">
                    <button type="submit" class="btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
