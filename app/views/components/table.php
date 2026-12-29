<div class="table-wrap">
    <table>
        <thead>
        <tr>
            <?php foreach ($headers as $header): ?>
                <th scope="col"><?= e($header) ?></th>
            <?php endforeach; ?>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($rows)): ?>
            <tr><td colspan="<?= max(1, count($headers)) ?>">Chưa có dữ liệu.</td></tr>
        <?php else: ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($row as $cell): ?>
                        <td><?= e($cell) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
