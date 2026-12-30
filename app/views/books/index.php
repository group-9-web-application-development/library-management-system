<div class="container-fluid px-4 py-3">
    <div class="row g-3">

        <?php if (!empty($books)): ?>
            <?php foreach ($books as $book): ?>

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 border rounded-4 p-2 shadow-sm">
                        <!-- Ảnh bìa sách -->
                        <div class="bg-light rounded-3 text-center p-2">
                            <img
                                src="<?= htmlspecialchars($book['cover_image']) ?>"
                                class="img-fluid"
                                style="height: 100px; object-fit: contain;"
                                alt="<?= htmlspecialchars($book['title']) ?>"
                            >
                        </div>

                        <!-- Thông tin sách -->
                        <div class="card-body p-1 pt-2">

                            <h6 class="card-title fw-bold mb-1"
                                style="font-size: 13px;">
                                <?= htmlspecialchars($book['title']) ?>
                            </h6>

                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <?= htmlspecialchars($book['author']) ?>
                                </small>

                                <small class="text-success fw-bold">
                                    <?= (int)$book['available_copies'] ?> left
                                </small>
                            </div>

                            <!-- Nút chức năng -->
                            <div class="d-flex gap-2 mt-2">

                                <a href="index.php?controller=book&action=detail&id=<?= (int)$book['book_id'] ?>"
                                   class="btn btn-outline-secondary btn-sm rounded-3">
                                    Details
                                </a>

                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <a href="index.php?controller=borrow&action=create&id=<?= (int)$book['book_id'] ?>"
                                       class="btn btn-warning btn-sm rounded-3 flex-grow-1 fw-bold">
                                        <i class="bi bi-journal-plus"></i> Borrow
                                    </a>
                                <?php else: ?>
                                    <a href="index.php?controller=auth&action=login"
                                       class="btn btn-warning btn-sm rounded-3 flex-grow-1 fw-bold">
                                        <i class="bi bi-journal-plus"></i> Borrow
                                    </a>
                                <?php endif; ?>

                            </div>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        <?php else: ?>

            <div class="col-12 text-center py-5">
                <h5 class="text-muted">No books found.</h5>
            </div>

        <?php endif; ?>

    </div>
</div>