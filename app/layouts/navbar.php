<nav>
    <!-- Le Logo à gauche -->
    <a href="/cinemiza/index.php" class="logo-link">
        <img src="/cinemiza/app/img/logo.png" alt="CineMiza Logo">
    </a>

    <!-- Les liens à droite -->
    <div class="nav-links">
        <a href="/cinemiza/index.php?page=home">
            🏠 Accueil
        </a>
        <a href="/cinemiza/index.php?page=movies">
            🎬 Films
        </a>
        <a href="/cinemiza/index.php?page=recommendations">
            ✨ Recommandations
        </a>
        <a href="/cinemiza/index.php?page=favorites">
            ❤️ Favoris
        </a>

        <!-- NOUVEAU LIEN ICI -->
        <a href="/cinemiza/index.php?page=preferences">
            ⚙️ Préférences
        </a>
    <a href="/cinemiza/index.php?page=quiz">
        🎯 Quiz
    </a>
     <a href="/cinemiza/index.php?page=assistant">🤖 Assistant</a>
        <a href="/cinemiza/index.php?page=profile">
            👤 Profil
        </a>


        <?php if (isset($_SESSION['user_id'])): ?>

            <a href="/cinemiza/app/cnx/user/logout.php" class="btn-logout-nav">Déconnexion</a>
        <?php else: ?>
            <a href="/cinemiza/app/cnx/user/login.php">Connexion</a>
        <?php endif; ?>
    </div>
</nav>