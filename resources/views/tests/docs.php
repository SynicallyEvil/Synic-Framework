<?php $title='Synic Documentation Browser'; ob_start(); ?>
<h1>Synic Documentation Browser</h1>
<p>The framework can enumerate its bundled Markdown documentation without requiring Composer or a docs server.</p>
<ul><?php foreach($pages as $slug=>$file): ?><li><a href="<?= route('tests.docs.page',['name'=>$slug]) ?>"><?= htmlspecialchars($file) ?></a></li><?php endforeach; ?></ul>
<p><a href="<?= route('tests.index') ?>">Back to diagnostics</a></p>
<?php $content=ob_get_clean(); require __DIR__.'/../layouts/app.php'; ?>
