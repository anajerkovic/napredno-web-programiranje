<h1>Kriptirani dokumenti</h1>

<div class="panel narrow">
    <?php if (!$dokumenti): ?>
        <p class="empty">Nema uploadanih dokumenata.</p>
    <?php else: ?>
        <?php foreach ($dokumenti as $d): ?>
            <?php $url = '?zadatak=preuzmi&file=' . urlencode($d['spremljeno']); ?>
            <div class="doc">
                <?php if (in_array($d['ext'], ['jpg', 'jpeg', 'png'])): ?>
                    <img src="<?= $url ?>&inline=1" alt="">
                <?php else: ?>
                    <div class="icon"><?= strtoupper(e($d['ext'])) ?></div>
                <?php endif; ?>
                <div class="info">
                    <?= e($d['naziv']) ?>
                    <small><?= e($d['datum']) ?></small>
                </div>
                <a class="btn small" href="<?= $url ?>">Preuzmi</a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
