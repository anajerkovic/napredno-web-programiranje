<?php
set_time_limit(0);
header('Content-Type: text/html; charset=utf-8');

spl_autoload_register(function (string $klasa) {
    require_once __DIR__ . "/src/$klasa.php";
});

try {
    $pdo = Database::connection();

    if (isset($_GET['reset'])) {
        $pdo->exec('TRUNCATE TABLE diplomski_radovi');
    }

    $log = [];
    $prazno = (int)$pdo->query('SELECT COUNT(*) FROM diplomski_radovi')->fetchColumn() === 0;

    if ($prazno || isset($_GET['osvjezi'])) {
        $scraper = new StupScraper(new HttpClient());
        $scraper->dohvatiISpremi();
        $log = $scraper->getLog();
    }

    $radovi = (new DiplomskiRadovi())->read();

    require __DIR__ . '/views/popis.php';
} catch (Throwable $e) {
    echo '<h3>Greška:</h3><pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}