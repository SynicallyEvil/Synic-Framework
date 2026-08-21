<?php $title='Synic Installed'; ob_start(); ?>
<h1>Synic installation complete</h1>
<p>The environment file was written and the web installer was locked.</p>
<p><strong>Environment:</strong> <code><?= htmlspecialchars($result['environment']) ?></code></p>
<p><strong>Lock:</strong> <code><?= htmlspecialchars($result['lock']) ?></code></p>
<p><a href="<?= route('home') ?>">Open the application</a></p>
<?php $content=ob_get_clean(); require __DIR__.'/../layouts/app.php'; ?>
