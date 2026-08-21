<?php $title='Synic Live Test'; ob_start(); ?>
<h1>Synic Live</h1>
<p>This component uses signed state, explicit <code>#[LiveAction]</code> methods, two-way model binding, CSRF protection, loading states, validation, and browser events.</p>
<div data-syn-live-endpoint="<?= route('live.dispatch') ?>"
     data-syn-component="counter"
     data-syn-state='<?= htmlspecialchars(json_encode($snapshot['state']), ENT_QUOTES, 'UTF-8') ?>'
     data-syn-signature="<?= htmlspecialchars($snapshot['signature'], ENT_QUOTES, 'UTF-8') ?>"
     data-syn-csrf="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
    <?= $snapshot['html'] ?>
</div>
<script src="<?= asset('synic-live.js') ?>"></script>
<p><a href="<?= route('tests.platform') ?>">Back to platform tests</a></p>
<?php $content=ob_get_clean(); require __DIR__.'/../layouts/app.php'; ?>
