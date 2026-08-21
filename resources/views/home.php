<?php ob_start(); ?>
<h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1><p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<p>Synic is running from <code><?= htmlspecialchars(app_base_path() ?: '/', ENT_QUOTES, 'UTF-8') ?></code>.</p>
<p><a class="button" href="<?= htmlspecialchars(route('tests.index'), ENT_QUOTES, 'UTF-8') ?>">Open Synic diagnostics</a></p>
<ul><li><a href="<?= route('tests.framework') ?>">Framework test</a></li><li><a href="<?= route('tests.database') ?>">Database test</a></li><li><a href="<?= route('tests.form') ?>">Validation + CSRF form test</a></li><li><a href="<?= route('api.status') ?>">JSON API test</a></li><li><a href="<?= route('hello',['name'=>'SynicallyEvil'],['demo'=>1]) ?>">Parameterized route test</a></li></ul>
<?php $content=ob_get_clean(); require __DIR__.'/layouts/app.php'; ?>
