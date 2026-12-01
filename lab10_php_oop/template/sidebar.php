<nav>
    <h4>Artikel</h4>
    <a href="<?= BASE_URL ?>/artikel/index" <?= $routeKey === "artikel/index" ? 'class="active"' : "" ?>>Daftar Artikel</a>
    <a href="<?= BASE_URL ?>/artikel/tambah" <?= $routeKey === "artikel/tambah" ? 'class="active"' : "" ?>>Tambah Artikel</a>
    <h4>Kategori</h4>
    <a href="<?= BASE_URL ?>/kategori/index" <?= $routeKey === "kategori/index" ? 'class="active"' : "" ?>>Daftar Kategori</a>
    <a href="<?= BASE_URL ?>/kategori/tambah" <?= $routeKey === "kategori/tambah" ? 'class="active"' : "" ?>>Tambah Kategori</a>
</nav>
