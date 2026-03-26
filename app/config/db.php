<?php
class Db {
    private static $pdo = null;

    public static function seConnecterBdd() {
        if (self::$pdo === null) {
            try {
                $env = parse_ini_file(__DIR__.'/../../.env');
                $host = $env['DB_HOST'] ?? 'localhost';
                $dbname = $env['DB_NAME'] ?? 'erp-php-mvc';
                $username = $env['DB_USER'] ?? 'root';
                $password = $env['DB_PASS'] ?? '';
                $charset = $env['DB_CHARSET'] ?? 'utf8mb4';
                
                self::$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=$charset", $username, $password);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die("Erreur de connexion à la base de données : " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
?>