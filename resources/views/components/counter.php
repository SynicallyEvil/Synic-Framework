<div class="live-counter">
    <p><strong>Message:</strong> <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <label>Two-way bound message<br>
        <input data-syn-model="message" value="<?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>">
    </label>
    <p><strong>Count:</strong> <?= (int)$count ?></p>
    <p>
        <button type="button" data-syn-action="decrement">-1</button>
        <button type="button" data-syn-action="increment">+1</button>
        <button type="button" data-syn-action="reset">Reset</button>
        <button type="button" data-syn-action="setMessage">Save message</button>
    </p>
    <p data-syn-loading>Updating...</p>
</div>
