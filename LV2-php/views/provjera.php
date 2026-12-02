<h1>Provjera okoline</h1>

<div class="panel narrow">
    <table>
        <?php foreach ($provjere as $opis => $ok): ?>
            <tr>
                <td><?= e($opis) ?></td>
                <td><?= $ok ? '✅' : '❌' ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php if ($dbGreska): ?>
        <div class="msg err" style="margin-top:16px"><?= e($dbGreska) ?></div>
    <?php endif; ?>
</div>
