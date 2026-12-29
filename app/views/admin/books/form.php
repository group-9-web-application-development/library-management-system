<?php require APP_ROOT . '/views/admin/sidebar.php'; ?>
<section class="admin-content">
    <h1>Thêm / sửa sách</h1>
    <form class="form-card">
        <label for="title">Tên sách</label>
        <input id="title" name="title">
        <label for="author">Tác giả</label>
        <input id="author" name="author">
        <label for="isbn">ISBN</label>
        <input id="isbn" name="isbn">
        <button class="button" type="button" disabled>Lưu (chưa nối xử lý)</button>
    </form>
</section>
