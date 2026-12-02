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

    // Napravi bazu, tablice i testne podatke ako ne postoje
    private static function osigurajShemu(PDO $pdo, string $dbName): void
    {
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName`
                    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$dbName`");

        $pdo->exec("CREATE TABLE IF NOT EXISTS korisnici (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ime VARCHAR(50),
            prezime VARCHAR(50),
            email VARCHAR(100)
        ) CHARACTER SET utf8mb4");

        $pdo->exec("CREATE TABLE IF NOT EXISTS projekti (
            id INT AUTO_INCREMENT PRIMARY KEY,
            naziv VARCHAR(100),
            opis TEXT
        ) CHARACTER SET utf8mb4");

        if ((int)$pdo->query('SELECT COUNT(*) FROM korisnici')->fetchColumn() === 0) {
            $ins = $pdo->prepare('INSERT INTO korisnici (ime, prezime, email) VALUES (?, ?, ?)');
            foreach ([
                ['Ana', 'Anić', 'ana@mail.com'],
                ['Ivo', 'Ivić', 'ivo@mail.com'],
                ['Marko', "O'Brien", 'marko@mail.com'],
            ] as $red) {
                $ins->execute($red);
            }
        }

        if ((int)$pdo->query('SELECT COUNT(*) FROM projekti')->fetchColumn() === 0) {
            $ins = $pdo->prepare('INSERT INTO projekti (naziv, opis) VALUES (?, ?)');
            foreach ([
                ['Web shop', 'Frontend redizajn'],
                ['Igrica', 'MonoGame projekt'],
            ] as $red) {
                $ins->execute($red);
            }
        }
    }
}
