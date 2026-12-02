<h1>Backup baze podataka</h1>

<div class="panel narrow">
    <?php if ($rezultat): ?>
        <div class="msg ok">
            Backup gotov: <?= $rezultat['tablica'] ?> tablica, <?= $rezultat['redaka'] ?> redaka.<br>
            Spremljeno: <strong><?= e($rezultat['txt']) ?></strong>
            i sažeto u <strong><?= e($rezultat['gz']) ?></strong>.
        </div>
    <?php endif; ?>

    <form method="POST" action="?zadatak=backup">
        <button class="btn" type="submit">Napravi backup</button>
    </form>
</div>

<div class="panel">
    <h2>Postojeći backupi</h2>
    <?php if (!$datoteke): ?>
        <p class="empty">Još nema backupa.</p>
    <?php else: ?>
        <table>
            <tr><th>Datoteka</th><th>Veličina</th><th></th></tr>
            <?php foreach ($datoteke as $d): ?>
                <tr>
                    <td><?= e($d['naziv']) ?></td>
                    <td><?= e($d['kb']) ?> KB</td>
                    <td><a class="btn small" href="?zadatak=backup&file=<?= urlencode($d['naziv']) ?>">Preuzmi</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>
