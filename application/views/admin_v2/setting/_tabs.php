<?php
/** Tab navigasi modul Menu / Role / User (Admin). $tab = menu|role|user. */
$tabs = ['menu' => ['Admin/Menu', 'Menu'], 'role' => ['Admin/Role', 'Role & Access'], 'user' => ['Admin/User', 'User']];
?>
<ul class="nav nav-tabs nav-bordered mb-3">
    <?php foreach ($tabs as $k => $t): ?>
    <li class="nav-item">
        <a href="<?= base_url($t[0]) ?>" class="nav-link<?= ($tab ?? '') === $k ? ' active' : '' ?>"><?= $t[1] ?></a>
    </li>
    <?php endforeach; ?>
</ul>
