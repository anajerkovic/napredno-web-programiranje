<?php
class XmlProfili
{
    private string $putanja;

    public function __construct()
    {
        $this->putanja = (require __DIR__ . '/../config.php')['putanje']['xml'];
    }

    // Vraća listu osoba [id, ime, prezime, email, spol, slika, zivotopis]
    public function read(): array
    {
        if (!is_file($this->putanja)) {
            throw new RuntimeException('Datoteka data/LV2.xml ne postoji.');
        }

        libxml_use_internal_errors(true);
        $xml = simplexml_load_file($this->putanja);

        if ($xml === false) {
            throw new RuntimeException('XML se nije uspio parsirati.');
        }

        $osobe = [];
        foreach ($xml->record as $r) {
            $osobe[] = [
                'id'        => (int)$r->id,
                'ime'       => (string)$r->ime,
                'prezime'   => (string)$r->prezime,
                'email'     => (string)$r->email,
                'spol'      => (string)$r->spol,
                'slika'     => (string)$r->slika,
                'zivotopis' => (string)$r->zivotopis,
            ];
        }

        return $osobe;
    }
}
