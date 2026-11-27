<?php
session_start();
require_once __DIR__ . '/security.php';
// Chemins absolus basés sur la racine du projet
define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/db/database.php';
require_once BASE_PATH . '/model/User.php';
require_once BASE_PATH . '/model/Movie.php';
require_once BASE_PATH . '/dao/UserDAO.php';
require_once BASE_PATH . '/dao/MovieDAO.php';
require_once BASE_PATH . '/dao/FavoriteDAO.php';
require_once BASE_PATH . '/services/AuthService.php';
require_once BASE_PATH . '/services/RecommendationService.php';
require_once BASE_PATH . '/util/helpers.php';

// Autoload simple (au cas où)
spl_autoload_register(function ($class) {
    $paths = ['model/', 'dao/', 'services/', 'util/'];
    foreach ($paths as $p) {
        if (file_exists(BASE_PATH . '/' . $p . $class . '.php')) {
            require_once BASE_PATH . '/' . $p . $class . '.php';
        }
    }
});