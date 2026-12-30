<section class="modal" id="<?= e($id) ?>" hidden aria-labelledby="<?= e($id) ?>-title">
    <div class="modal-card" role="dialog" aria-modal="true">
        <button class="modal-close" type="button" data-modal-close aria-label="Đóng">×</button>
        <h2 id="<?= e($id) ?>-title"><?= e($title) ?></h2>
        <p><?= e(isset($body) ? $body : '') ?></p>
    </div>
</section>
