<h1>Upload i kriptiranje</h1>

<div class="panel narrow">
    <?php if ($poruka): ?><div class="msg ok"><?= e($poruka) ?></div><?php endif; ?>
    <?php if ($greska): ?><div class="msg err"><?= e($greska) ?></div><?php endif; ?>

    <form method="POST" action="?zadatak=upload" enctype="multipart/form-data">
        <input type="file" name="document" accept=".pdf,.jpg,.jpeg,.png" required>
        <button class="btn" type="submit">Uploadaj</button>
    </form>
    <p><a href="?zadatak=dokumenti">Pogledaj sve dokumente →</a></p>
</div>
