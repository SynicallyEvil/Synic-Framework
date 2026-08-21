<article class="synic-card">
    <?php if (!empty($title)): ?><h3><?= htmlspecialchars((string)$title, ENT_QUOTES) ?></h3><?php endif; ?>
    <div><?= $slot ?? '' ?></div>
</article>
