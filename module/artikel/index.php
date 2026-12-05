<?php
$db = new Database();
$dataArtikel = $db->getAllArtikel();
?>
<h2>Daftar Artikel</h2>
<a href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel</a>
<table class="data">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($dataArtikel)): ?>
            <tr><td colspan="4">Belum ada data artikel.</td></tr>
        <?php else: ?>
            <?php $no = 1; foreach ($dataArtikel as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($row['isi'], ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <a href="/lab10_php_oop/artikel/ubah?id=<?= $row['id'] ?>">Ubah</a> |
                    <a href="/lab10_php_oop/artikel/hapus?id=<?= $row['id'] ?>" onclick="return confirm('Hapus artikel ini?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>