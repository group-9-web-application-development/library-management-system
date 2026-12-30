<?php if (!empty($message)): ?>
    <div class="toast toast-<?= e(isset($type) ? $type : 'info') ?>" role="status">
        <?= e($message) ?>
    </div>
<?php endif; ?>
