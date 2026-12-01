
<?php
class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        $env = parse_ini_file(__DIR__ . '/../.env');

        try {
            $dsn = "mysql:host={$env['DB_HOST']};"
                 . "port={$env['DB_PORT']};"
                 . "dbname={$env['DB_NAME']};"
                 . "charset=utf8mb4";

            $this->conn = new PDO(
                $dsn,
                $env['DB_USER'],
                $env['DB_PASSWORD'],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_SSL_CA => $env['DB_SSL_CA'],
                    PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true
                ]
            );

        } catch (PDOException $e) {
            error_log("Database connection error: " . $e->getMessage());
            die("Erreur de connexion à la base de données.");
        }
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance->conn;
    }
}
