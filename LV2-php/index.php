<?php
header('Content-Type: text/html; charset=utf-8');

spl_autoload_register(function (string $klasa) {
    require_once __DIR__ . "/src/$klasa.php";
});

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

$zadatak = $_GET['zadatak'] ?? 'naslovnica';
$poruka  = null;
$greska  = null;

try {
    switch ($zadatak) {

        // ---------- Zadatak 1 ----------
        case 'backup':
            $backup = new BackupBaze();

            if (isset($_GET['file'])) {
                $backup->preuzmi($_GET['file']);
                exit;
            }

            $rezultat = null;
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $rezultat = $backup->napravi();
            }
            $datoteke = $backup->popis();
            $view = 'backup';
            break;

        // ---------- Zadatak 2 ----------
        case 'upload':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                try {
                    $dok = (new KriptiraniDokument())->create($_FILES['document'] ?? []);
                    $dok->save();
                    $poruka = 'Datoteka "' . $dok->naziv . '" je kriptirana i spremljena.';
                } catch (RuntimeException $ex) {
                    $greska = $ex->getMessage();
                }
            }
            $view = 'upload';
            break;

        case 'dokumenti':
            $dokumenti = (new KriptiraniDokument())->read();
            $view = 'dokumenti';
            break;

        case 'preuzmi':
            $d = (new KriptiraniDokument())->dohvati($_GET['file'] ?? '');
            $disp = isset($_GET['inline']) ? 'inline' : 'attachment';
            header('Content-Type: ' . $d['mime']);
            header('Content-Disposition: ' . $disp . '; filename="' . str_replace('"', '', $d['naziv']) . '"');
            header('Content-Length: ' . strlen($d['sadrzaj']));
            echo $d['sadrzaj'];
            exit;

        // ---------- Zadatak 3 ----------
        case 'profili':
            try {
                $osobe = (new XmlProfili())->read();
            } catch (RuntimeException $ex) {
                $osobe  = [];
                $greska = $ex->getMessage();
            }
            $view = 'profili';
            break;

        // ---------- Provjera okoline ----------
        case 'provjera':
            $cfg = require __DIR__ . '/config.php';
            $provjere = [
                'PHP >= 7.4 (' . PHP_VERSION . ')' => version_compare(PHP_VERSION, '7.4.0', '>='),
                'Ekstenzija openssl'               => extension_loaded('openssl'),
                'AES-256-GCM podržan'              => extension_loaded('openssl') && in_array('aes-256-gcm', openssl_get_cipher_methods()),
                'Ekstenzija pdo_mysql'             => extension_loaded('pdo_mysql'),
                'Ekstenzija fileinfo'              => extension_loaded('fileinfo'),
                'Ekstenzija zlib (gzip)'           => extension_loaded('zlib'),
                'Ekstenzija simplexml'             => extension_loaded('simplexml'),
                'Mapa uploads/ upisiva'            => is_dir($cfg['putanje']['uploads']) && is_writable($cfg['putanje']['uploads']),
                'Mapa backups/ upisiva'            => is_dir($cfg['putanje']['backups']) && is_writable($cfg['putanje']['backups']),
                'Datoteka data/LV2.xml postoji'    => is_file($cfg['putanje']['xml']),
            ];
            $dbGreska = null;
            try {
                Database::connection();
            } catch (Throwable $t) {
                $dbGreska = $t->getMessage();
            }
            $provjere['Spajanje na bazu'] = $dbGreska === null;
            $view = 'provjera';
            break;

        default:
            $zadatak = 'naslovnica';
            $view = 'naslovnica';
    }

    require __DIR__ . '/views/header.php';
    require __DIR__ . "/views/$view.php";
    require __DIR__ . '/views/footer.php';

} catch (Throwable $ex) {
    echo '<h3>Greška:</h3><pre>' . htmlspecialchars($ex->getMessage()) . '</pre>';
}
