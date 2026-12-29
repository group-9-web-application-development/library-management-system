<label for="<?= e($name) ?>"><?= e($label) ?></label>
<input
    id="<?= e($name) ?>"
    name="<?= e($name) ?>"
    type="<?= e(isset($type) ? $type : 'text') ?>"
    value="<?= e(isset($value) ? $value : '') ?>"
>
