<?php $title='Install Synic'; ob_start(); ?>
<h1>Install Synic</h1>
<?php if (!$available): ?>
<p>The web installer is disabled or already locked. Set <code>INSTALLER_ENABLED=true</code> only while installing.</p>
<?php else: ?>
<h2>Server checks</h2>
<ul><?php foreach($requirements as $name=>$check): ?><li><?= $check['ok']?'PASS':'FAIL' ?> — <?= htmlspecialchars($name) ?>: <?= htmlspecialchars($check['details']) ?></li><?php endforeach; ?></ul>
<form method="post" action="<?= route('installer.store') ?>">
<?= csrf_field() ?>
<label>Application name <input name="app_name" value="Synic Application" required></label><br>
<label>Application URL <input name="app_url" value="<?= htmlspecialchars((string)config('app.url')) ?>" required></label><br>
<label>Database driver <select name="db_driver"><option value="sqlite">SQLite</option><option value="mysql">MySQL/MariaDB</option><option value="pgsql">PostgreSQL</option><option value="sqlsrv">SQL Server</option></select></label><br>
<label>Database host <input name="db_host" value="127.0.0.1"></label><br>
<label>Database port <input name="db_port" value="3306"></label><br>
<label>Database/name/path <input name="db_database"></label><br>
<label>Database user <input name="db_username"></label><br>
<label>Database password <input type="password" name="db_password"></label><br>
<button type="submit">Install Synic</button>
</form>
<?php endif; ?>
<?php $content=ob_get_clean(); require __DIR__.'/../layouts/app.php'; ?>
