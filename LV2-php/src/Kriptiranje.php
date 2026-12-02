<?php
class Kriptiranje
{
    private const CIPHER = 'aes-256-gcm';
    private string $kljuc;

    public function __construct()
    {
        $cfg = (require __DIR__ . '/../config.php')['crypto'];
        $this->kljuc = hash('sha256', $cfg['secret'], true); // 32 bajta
    }

    // Zapis: IV (12 B) | auth tag (16 B) | ciphertext
    public function kriptiraj(string $plain): string
    {
        $iv = random_bytes(12);
        $cipher = openssl_encrypt($plain, self::CIPHER, $this->kljuc, OPENSSL_RAW_DATA, $iv, $tag);

        if ($cipher === false) {
            throw new RuntimeException('Kriptiranje nije uspjelo.');
        }

        return $iv . $tag . $cipher;
    }

    public function dekriptiraj(string $data): ?string
    {
        if (strlen($data) < 28) {
            return null;
        }

        $iv     = substr($data, 0, 12);
        $tag    = substr($data, 12, 16);
        $cipher = substr($data, 28);

        $plain = openssl_decrypt($cipher, self::CIPHER, $this->kljuc, OPENSSL_RAW_DATA, $iv, $tag);

        return $plain === false ? null : $plain;
    }
}
