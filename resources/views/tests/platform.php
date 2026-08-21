<?php $title='Synic Platform Expansion'; ob_start(); ?>
<h1>Synic Platform Expansion</h1>
<p>This page checks the newer ORM, authentication, installer, package discovery, Admin, Live, observability, performance, testing, and legacy-migration primitives.</p>
<table>
    <thead><tr><th>Check</th><th>Status</th><th>Details</th></tr></thead>
    <tbody>
    <?php foreach ($checks as $name => $check): ?>
        <tr><td><?= htmlspecialchars($name) ?></td><td><?= $check['passed'] ? 'PASS' : 'FAIL' ?></td><td><code><?= htmlspecialchars((string)$check['details']) ?></code></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p><a href="<?= route('tests.admin') ?>">Synic Admin test</a> · <a href="<?= route('tests.live') ?>">Synic Live test</a> · <a href="<?= route('tests.index') ?>">All diagnostics</a></p>
<?php $content=ob_get_clean(); require __DIR__.'/../layouts/app.php'; ?>
