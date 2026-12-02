<?php
$naslovi = [
    'naslovnica' => 'LV2',
    'backup'     => 'Backup baze',
    'upload'     => 'Upload dokumenta',
    'dokumenti'  => 'Dokumenti',
    'profili'    => 'Profili',
    'provjera'   => 'Provjera okoline',
];
$aktivan = fn(string $z) => $zadatak === $z ? 'active' : '';
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($naslovi[$zadatak] ?? 'LV2') ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="nav">
    <a class="brand" href="index.php">LV2</a>
    <a class="<?= $aktivan('backup') ?>" href="?zadatak=backup">Backup</a>
    <a class="<?= $aktivan('upload') ?>" href="?zadatak=upload">Upload</a>
    <a class="<?= $aktivan('dokumenti') ?>" href="?zadatak=dokumenti">Dokumenti</a>
    <a class="<?= $aktivan('profili') ?>" href="?zadatak=profili">Profili</a>
</nav>
<div class="container">
