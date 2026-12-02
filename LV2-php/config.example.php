<?php
// Kopiraj ovu datoteku u config.php i upiši svoje podatke.
return [
    'db' => [
        'host' => 'localhost',
        'user' => 'root',
        'pass' => '',
        'name' => 'lv2',
    ],
    'crypto' => [
        'secret' => 'PROMIJENI-ME',
    ],
    'putanje' => [
        'uploads' => __DIR__ . '/uploads/',
        'backups' => __DIR__ . '/backups/',
        'xml'     => __DIR__ . '/data/LV2.xml',
    ],
];
