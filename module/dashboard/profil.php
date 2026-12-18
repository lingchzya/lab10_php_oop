<?php $user = Auth::user(); ?>
<h2>Profil Pengguna</h2>
<table class="data">
    <tr>
        <th width="150">ID Pengguna</th>
        <td><?= (int)$user["id"] ?></td>
    </tr>
    <tr>
        <th>Nama Lengkap</th>
        <td><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <tr>
        <th>Hak Akses (Role)</th>
        <td><?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
</table>
<br>
<a href="/lab10_php_oop/dashboard/index">&laquo; Kembali ke Dashboard</a>