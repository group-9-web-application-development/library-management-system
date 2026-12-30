<span class="badge badge-<?= e(strtolower(isset($status) ? $status : 'unknown')) ?>">
    <?= e(isset($label) ? $label : (isset($status) ? $status : '—')) ?>
</span>
