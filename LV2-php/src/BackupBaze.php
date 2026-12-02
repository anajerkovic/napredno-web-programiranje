<?php
class BackupBaze
{
    private PDO $pdo;
    private string $dir;

    public function __construct()
    {
        $this->pdo = Database::connection();
        $this->dir = (require __DIR__ . '/../config.php')['putanje']['backups'];
    }

    // Backup svih tablica u .txt, pa sažimanje u .gz
    public function napravi(): array
    {
        if (!is_dir($this->dir)) {
            mkdir($this->dir, 0775, true);
        }

        $stamp = date('Y-m-d_H-i-s');
        $txt   = $this->dir . "backup_$stamp.txt";
        $gz    = $txt . '.gz';

        $tablice = $this->pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        $out     = fopen($txt, 'w');
        $redaka  = 0;

        foreach ($tablice as $tablica) {
            $stmt = $this->pdo->query("SELECT * FROM `$tablica`");

            while ($red = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $stupci      = implode(', ', array_keys($red));
                $vrijednosti = implode(', ', array_map(
                    fn($v) => $v === null ? 'NULL' : $this->pdo->quote((string)$v),
                    $red
                ));

                fwrite($out, "INSERT INTO $tablica ($stupci)\nVALUES ($vrijednosti);\n");
                $redaka++;
            }
        }
        fclose($out);

        // sažimanje .txt datoteke
        $in = fopen($txt, 'rb');
        $zp = gzopen($gz, 'wb9');
        while (!feof($in)) {
            gzwrite($zp, fread($in, 8192));
        }
        fclose($in);
        gzclose($zp);

        return [
            'tablica' => count($tablice),
            'redaka'  => $redaka,
            'txt'     => basename($txt),
            'gz'      => basename($gz),
        ];
    }

    public function popis(): array
    {
        $rezultat = [];

        if (is_dir($this->dir)) {
            foreach (scandir($this->dir) as $f) {
                if (preg_match('/^backup_.+\.(txt|gz)$/', $f)) {
                    $rezultat[] = [
                        'naziv' => $f,
                        'kb'    => number_format(filesize($this->dir . $f) / 1024, 1),
                    ];
                }
            }
            rsort($rezultat);
        }

        return $rezultat;
    }

    public function preuzmi(string $datoteka): void
    {
        $f = basename($datoteka);

        if (!preg_match('/^backup_[\d_\-]+\.txt(\.gz)?$/', $f) || !is_file($this->dir . $f)) {
            throw new RuntimeException('Datoteka ne postoji.');
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $f . '"');
        header('Content-Length: ' . filesize($this->dir . $f));
        readfile($this->dir . $f);
    }
}
