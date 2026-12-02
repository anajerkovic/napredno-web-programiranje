<h1>Profili (<?= count($osobe) ?>)</h1>

<?php if ($greska): ?>
    <div class="msg err"><?= e($greska) ?></div>
<?php else: ?>
    <input type="search" id="search" placeholder="Traži po imenu, prezimenu ili emailu...">

    <div class="grid">
        <?php foreach ($osobe as $o): ?>
            <div class="card">
                <img src="<?= e($o['slika']) ?>" alt="<?= e($o['ime'] . ' ' . $o['prezime']) ?>">
                <h2><?= e($o['ime']) ?> <?= e($o['prezime']) ?></h2>
                <a class="email" href="mailto:<?= e($o['email']) ?>"><?= e($o['email']) ?></a>
                <p class="bio"><?= e($o['zivotopis']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <script>
        document.getElementById('search').addEventListener('input', function () {
            const q = this.value.toLowerCase();
            document.querySelectorAll('.card').forEach(function (c) {
                const t = c.querySelector('h2').textContent + ' ' + c.querySelector('.email').textContent;
                c.style.display = t.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    </script>
<?php endif; ?>
