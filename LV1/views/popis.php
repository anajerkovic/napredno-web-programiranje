<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Diplomski radovi</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; }
        .rad { border-bottom: 1px solid #ccc; padding: 10px 0; }
        .log { background: #eef; padding: 8px; }
    </style>
</head>
<body>
    <h1>Diplomski radovi (<?= count($radovi) ?>)</h1>
    <p>
        <a href="?osvjezi=1">Ponovno dohvati sa stranice</a> |
        <a href="?reset=1">Isprazni tablicu i dohvati ponovno</a>
    </p>

    <?php if ($log): ?>
        <div class="log"><?= implode('<br>', array_map('htmlspecialchars', $log)) ?></div>
    <?php endif; ?>

    <?php foreach ($radovi as $r): ?>
        <div class="rad">
            <h3><?= $r['id'] ?>. <?= htmlspecialchars($r['naziv_rada']) ?></h3>
            <p>
                <b>OIB tvrtke:</b> <?= htmlspecialchars($r['oib_tvrtke']) ?><br>
                <b>Link:</b>
                <a href="<?= htmlspecialchars($r['link_rada']) ?>" target="_blank">
                    <?= htmlspecialchars($r['link_rada']) ?>
                </a>
            </p>
            <p><?= nl2br(htmlspecialchars(mb_substr($r['tekst_rada'], 0, 300))) ?>...</p>
        </div>
    <?php endforeach; ?>
</body>
</html>