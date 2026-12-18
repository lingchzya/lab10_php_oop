<?php
$db = new Database();
$users = $db->getAllUsers();
?>
<h2>Panel Pengelolaan Admin</h2>
<p>Halaman ini hanya dapat diakses oleh pengguna dengan role <strong>admin</strong>.</p>
<table class="data">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td><?= (int)$u["id"] ?></td>
            <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>