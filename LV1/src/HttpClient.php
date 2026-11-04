<?php
class HttpClient
{
    public function get(string $url): string
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_USERAGENT      => 'Mozilla/5.0',
            CURLOPT_SSL_VERIFYPEER => false, // samo za vježbu
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);
        $html = curl_exec($ch);
        curl_close($ch);

        return $html ?: '';
    }
}