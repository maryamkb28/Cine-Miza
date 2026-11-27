<?php
requireAdmin();
$userDAO = new UserDAO();

$q       = trim($_GET['q'] ?? '');
$perPage = 15;
$total   = $userDAO->countSearch($q);
$pages   = max(1, (int) ceil($total / $perPage));
$p       = min($pages, max(1, (int) ($_GET['p'] ?? 1)));
$users   = $userDAO->search($q, $perPage, ($p - 1) * $perPage);
?>
<div class="container admin-page">

    <div class="page-head">
        <h1 class="page-title">👥 Gestion des utilisateurs</h1>
        <span class="count-chip"><?= $total ?> <?= $total > 1 ? 'utilisateurs' : 'utilisateur' ?></span>
    </div>

    <?php showFlash(); ?>

    <form method="GET" action="/cinemiza/index.php" class="search-bar">
        <input type="hidden" name="page" value="admin_users">
        <div class="search-field">
            <span class="search-icon">🔍</span>
            <input type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher un nom ou un email…">
        </div>
        <button type="submit" class="btn-search">Rechercher</button>
        <?php if ($q !== ''): ?>
            <a href="/cinemiza/index.php?page=admin_users" class="btn-reset">✕ Réinitialiser</a>
        <?php endif; ?>
    </form>

    <div class="table-card">
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Inscription</th>
                        <th class="col-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <?php $isAdminRow = $user['role'] === 'admin'; ?>
                        <tr>
                            <td class="col-id">#<?= (int)$user['id'] ?></td>
                            <td>
                                <div class="cell-user">
                                    <span class="avatar <?= $isAdminRow ? 'avatar-admin' : '' ?>">
                                        <?= e(mb_strtoupper(mb_substr($user['username'], 0, 1))) ?>
                                    </span>
                                    <strong><?= e($user['username']) ?></strong>
                                </div>
                            </td>
                            <td class="col-email"><?= e($user['email']) ?></td>
                            <td>
                                <span class="role-badge <?= $isAdminRow ? 'role-admin' : 'role-user' ?>">
                                    <?= $isAdminRow ? '🛡️ Admin' : 'Utilisateur' ?>
                                </span>
                            </td>
                            <td class="col-date"><?= date('d/m/Y', strtotime($user['created_at'])) ?></td>
                            <td class="col-actions">
                                <?php if (!$isAdminRow): ?>
                                    <form method="POST" action="/cinemiza/api/delete_user.php" class="inline-form"
                                          onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int)$user['id'] ?>">
                                        <button type="submit" class="btn-danger">🗑️ Supprimer</button>
                                    </form>
                                <?php else: ?>
                                    <span class="protected">🔒 Protégé</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$users): ?>
                        <tr><td colspan="6" class="empty-row">Aucun utilisateur trouvé.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php renderPagination('admin_users', $p, $pages, $q); ?>
</div>