<?php
class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo === null) {
            $cfg = (require __DIR__ . '/../config.php')['db'];

            $pdo = new PDO(
                "mysql:host={$cfg['host']};charset=utf8mb4",
                $cfg['user'],
                $cfg['pass'],
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            self::osigurajShemu($pdo, $cfg['name']);
            self::$pdo = $pdo;
        }

        return self::$pdo;
    }

    // Napravi bazu i tablicu ako ne postoje
    private static function osigurajShemu(PDO $pdo, string $dbName): void
    {
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName`
                    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$dbName`");
        $pdo->exec("CREATE TABLE IF NOT EXISTS diplomski_radovi (
            id INT AUTO_INCREMENT PRIMARY KEY,
            naziv_rada VARCHAR(500) NOT NULL,
            tekst_rada TEXT,
            link_rada VARCHAR(500) NOT NULL,
            oib_tvrtke VARCHAR(20),
            UNIQUE KEY uq_link (link_rada)
        ) CHARACTER SET utf8mb4");
    }
}