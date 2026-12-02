<?php
class KriptiraniDokument implements iDokumenti
{
    public const DOZVOLJENO = [
        'pdf'  => 'application/pdf',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
    ];
    private const MAX_VELICINA = 10 * 1024 * 1024; // 10 MB

    public $naziv;
    public $tmp_putanja;
    public $velicina;
    public $spremljeno;

    private string $dir;
    private Kriptiranje $kripto;

    public function __construct()
    {
        $this->dir    = (require __DIR__ . '/../config.php')['putanje']['uploads'];
        $this->kripto = new Kriptiranje();
    }

    // $data je element iz $_FILES; baca RuntimeException ako nije valjan
    public function create(array $data)
    {
        if (($data['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Odaberi datoteku (upload nije uspio).');
        }

        $ext  = strtolower(pathinfo($data['name'], PATHINFO_EXTENSION));
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($data['tmp_name']);

        if (!isset(self::DOZVOLJENO[$ext]) || self::DOZVOLJENO[$ext] !== $mime) {
            throw new RuntimeException('Dozvoljeni su samo pdf, jpeg i png.');
        }
        if ($data['size'] > self::MAX_VELICINA) {
            throw new RuntimeException('Datoteka je prevelika (maksimalno 10 MB).');
        }

        $this->naziv       = preg_replace('/[^\w.\-]/', '_', basename($data['name']));
        $this->tmp_putanja = $data['tmp_name'];
        $this->velicina    = $data['size'];

        return $this;
    }

    // Na serveru ostaje samo kriptirana verzija
    public function save()
    {
        if (!is_dir($this->dir)) {
            mkdir($this->dir, 0775, true);
        }

        $this->spremljeno = time() . '_' . $this->naziv . '.enc';
        $kriptirano = $this->kripto->kriptiraj(file_get_contents($this->tmp_putanja));

        return file_put_contents($this->dir . $this->spremljeno, $kriptirano) !== false;
    }

    // Popis svih kriptiranih dokumenata
    public function read()
    {
        $rezultat = [];

        if (is_dir($this->dir)) {
            foreach (scandir($this->dir) as $f) {
                if (substr($f, -4) !== '.enc') {
                    continue;
                }
                $naziv = self::prikaznoIme($f);
                $rezultat[] = [
                    'spremljeno' => $f,
                    'naziv'      => $naziv,
                    'ext'        => strtolower(pathinfo($naziv, PATHINFO_EXTENSION)),
                    'datum'      => date('d.m.Y. H:i', filemtime($this->dir . $f)),
                ];
            }
        }

        usort($rezultat, fn($a, $b) => strcmp($b['spremljeno'], $a['spremljeno']));
        return $rezultat;
    }

    // Dekriptira dokument za preuzimanje
    public function dohvati(string $spremljeno): array
    {
        $f = basename($spremljeno); // sprječava path traversal

        if (!preg_match('/^\d+_.+\.enc$/', $f) || !is_file($this->dir . $f)) {
            throw new RuntimeException('Dokument ne postoji.');
        }

        $plain = $this->kripto->dekriptiraj(file_get_contents($this->dir . $f));
        if ($plain === null) {
            throw new RuntimeException('Dekriptiranje nije uspjelo (pogrešan ključ ili oštećena datoteka).');
        }

        $naziv = self::prikaznoIme($f);
        $ext   = strtolower(pathinfo($naziv, PATHINFO_EXTENSION));

        return [
            'naziv'   => $naziv,
            'mime'    => self::DOZVOLJENO[$ext] ?? 'application/octet-stream',
            'sadrzaj' => $plain,
        ];
    }

    // "1733160000_slika.png.enc" -> "slika.png"
    private static function prikaznoIme(string $f): string
    {
        return preg_replace('/^\d+_/', '', preg_replace('/\.enc$/', '', $f));
    }
}
