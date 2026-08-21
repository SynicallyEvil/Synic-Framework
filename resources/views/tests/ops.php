<?php $title='Synic Operations'; ob_start(); ?>
<h1>Synic Operations Snapshot</h1>
<p>This diagnostic view demonstrates the data available to a protected production dashboard. Do not expose an operations dashboard publicly in a real application.</p>
<table><tbody><?php foreach($snapshot as $key=>$value): ?><tr><th><?= htmlspecialchars((string)$key) ?></th><td><code><?= htmlspecialchars(is_scalar($value)?(string)$value:json_encode($value)) ?></code></td></tr><?php endforeach; ?></tbody></table>
<p><a href="<?= route('tests.index') ?>">Back to diagnostics</a></p>
<?php $content=ob_get_clean(); require __DIR__.'/../layouts/app.php'; ?>
