<?php $title='Synic Docs: '.$name; ob_start(); ?>
<h1><?= htmlspecialchars($name) ?></h1>
<p><a href="<?= route('tests.docs') ?>">Back to documentation list</a></p>
<pre style="white-space:pre-wrap;overflow:auto"><?= htmlspecialchars($markdown) ?></pre>
<?php $content=ob_get_clean(); require __DIR__.'/../layouts/app.php'; ?>
