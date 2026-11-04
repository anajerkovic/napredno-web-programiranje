<?php
class StupScraper
{
    private array $config;
    private HttpClient $http;
    private array $log = [];

    public function __construct(HttpClient $http)
    {
        $this->config = (require __DIR__ . '/../config.php')['scraper'];
        $this->http = $http;
    }

    public function getLog(): array
    {
        return $this->log;
    }

    // Dohvaća radove sa svih stranica i sprema ih u bazu
    public function dohvatiISpremi(): void
    {
        for ($i = $this->config['page_from']; $i <= $this->config['page_to']; $i++) {
            $html = $this->http->get($this->config['base_url'] . $i . '/');

            if ($html === '') {
                $this->log[] = "Stranica $i: nije dohvaćena (provjeri internet).";
                continue;
            }

            $radovi = $this->parsirajStranicu($html);
            foreach ($radovi as $podaci) {
                $podaci['tekst_rada'] = $this->dohvatiTekst($podaci['link_rada']);
                (new DiplomskiRadovi())->create($podaci)->save();
            }

            $this->log[] = "Stranica $i: pronađeno radova: " . count($radovi);
        }
    }

    // Vraća listu [naziv_rada, link_rada, oib_tvrtke] s jedne stranice
    private function parsirajStranicu(string $html): array
    {
        $xp = $this->xpath($html);
        $rezultat = [];

        foreach ($xp->query('//article') as $article) {
            $img = $xp->query('.//img', $article)->item(0);
            $a   = $xp->query('.//h2//a | .//h3//a | .//a[@href]', $article)->item(0);
            if (!$img || !$a) {
                continue;
            }

            $rezultat[] = [
                'naziv_rada' => trim($a->textContent),
                'link_rada'  => $a->getAttribute('href'),
                'oib_tvrtke' => $this->izvuciOib($img->getAttribute('src')),
            ];
        }

        return $rezultat;
    }

    private function dohvatiTekst(string $link): string
    {
        $xp = $this->xpath($this->http->get($link));

        $nodes = $xp->query('//div[contains(@class,"entry-content")]//p');
        if ($nodes->length === 0) {
            $nodes = $xp->query('//article//p');
        }

        $odlomci = [];
        foreach ($nodes as $p) {
            $odlomci[] = trim($p->textContent);
        }

        return trim(implode("\n", $odlomci));
    }

    // OIB su 11 znamenki u imenu slike
    private function izvuciOib(string $src): string
    {
        return preg_match('/(\d{11})/', $src, $m) ? $m[1] : '';
    }

    private function xpath(string $html): DOMXPath
    {
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();

        return new DOMXPath($dom);
    }
}