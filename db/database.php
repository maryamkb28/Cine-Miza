<?php
class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        // Chargement des variables d'environnement
        $env = parse_ini_file(__DIR__ . '/../.env');

        try {
            $this->conn = new PDO(
                "mysql:host={$env['DB_HOST']};dbname={$env['DB_NAME']};charset=utf8mb4",
                $env['DB_USER'],
                $env['DB_PASSWORD'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false // Option ajoutée pour le LIMIT
                ]
            );
        } catch (PDOException $e) {
            die("Erreur DB: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance->conn;
    }
}