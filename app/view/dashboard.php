<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: /cinemiza/app/cnx/user/login.php');
    exit;
}
$username = $_SESSION['username'] ?? 'Utilisateur';
?>

<div class="container">
    <!-- Titre de bienvenue -->
    <h1 class="page-title" style="justify-content: center; text-align: center; width: 100%;">
        Bienvenue, <?= htmlspecialchars($username) ?> 👋
    </h1>

    <!-- Cartes du tableau de bord -->
    <div class="dashboard-grid">

        <div class="dashboard-card">
            <div class="card-icon">❤️</div>
            <h3>Vos favoris</h3>
            <p>Retrouvez tous les films que vous avez aimés.</p>
            <a href="/cinemiza/index.php?page=favorites" class="btn-card">Voir mes favoris</a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">✨</div>
            <h3>Vos recommandations</h3>
            <p>Des films sélectionnés spécialement pour vous.</p>
            <a href="/cinemiza/index.php?page=recommendations" class="btn-card">Voir mes recommandations</a>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">⚙️</div>
            <h3>Vos préférences</h3>
            <p>Modifiez vos genres préférés pour affiner vos recommandations.</p>
            <a href="/cinemiza/index.php?page=preferences" class="btn-card">Modifier mes préférences</a>
        </div>

    </div>
</div>