<?php $title='Synic Admin Test'; ob_start(); ?>
<h1>Synic Admin</h1>
<p>This is the optional metadata-driven admin layer. It is intentionally not wired to destructive CRUD actions in the public diagnostic build.</p>
<section><?= $adminHtml ?></section>
<section><?= $resourceHtml ?></section>
<p><a href="<?= route('tests.platform') ?>">Back to platform tests</a></p>
<?php $content=ob_get_clean(); require __DIR__.'/../layouts/app.php'; ?>
