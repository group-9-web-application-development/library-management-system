
<section class="px-3 py-3" style="background-color: #fff58a;">
    <h1 class="h2 fw-bold mb-1" style="color: #101e4b;">
        Discover a World of Knowledge
    </h1>
    <p class="small mb-2">
        Search by book title or author, or filter by category, publisher, and year.<br>
        Submit borrow requests for multiple books at once.
    </p>

    <form action="<?= e(BASE_URL) ?>/books" method="get" class="row g-2 align-items-center">
        <div class="col-md-5">
            <input class="form-control rounded-pill" type="search" name="q"
                   placeholder="Search by book title or author...">
        </div>
        <div class="col-6 col-md-2">
                <select name="category" class="form-select rounded-pill">
                <option value="">All Categories</option>
                <option value="1">Công nghệ thông tin</option>
                <option value="2">Kinh tế</option>
                <option value="3">Bài học</option>
                <option value="4">Văn học</option>
            </select>
        </div>
        <div class="col-6 col-md-2">
            <select name="publisher" class="form-select rounded-pill">
    <option value="">All Publishers</option>
    <option value="NXB Giáo Dục">NXB Giáo Dục</option>
    <option value="NXB Văn Học">NXB Văn Học</option>
</select>
        </div>
        <div class="col-6 col-md-2">
            <select name="year" class="form-select rounded-pill">
    <option value="">All Years</option>
    <option value="2020">2020</option>
    <option value="2021">2021</option>
    <option value="2022">2022</option>
    <option value="2023">2023</option>
</select>
        </div>
        <div class="col-6 col-md-1">
            <button class="btn rounded-pill w-100" type="submit"
                    style="background-color: #f4e51c; color: #101e4b;">Search</button>
        </div>
        <div class="col-8">
            <label class="small mb-0">
                <input type="checkbox" name="available" value="1">
                Available copies only
            </label>
        </div>
        <div class="col-4 text-end">
            <a class="small" href="<?= e(BASE_URL) ?>/">Clear Filters</a>
        </div>
    </form>
</section>

<section class="section-heading mt-4">
    <div>
        <p class="eyebrow">Catalog</p>
        <h2>Featured Books</h2>
    </div>

</section>
<div class="container-fluid px-3 py-3" style="background-color: #fbfaf3;">
    <div class="row g-3">
        <?php if (!empty($books)): ?>
            <?php foreach ($books as $book): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card h-100 p-3 rounded-4"
                         style="border: 1px solid #e8e1cc;">

                        <div class="rounded-3 d-flex justify-content-center align-items-center"
                             style="height: 151px; background-color: #f6f2df;">
                            <img
                                src="<?= e(BASE_URL . '/public/assets/' . ltrim($book['cover_image'], '/')) ?>"
                                alt="<?= e($book['title']) ?>"
                                style="height: 130px; max-width: 90%; object-fit: contain;"
                            >
                        </div>

                        <div class="pt-2">
                            <h6 class="fw-bold mb-1"><?= e($book['title']) ?></h6>

                            <div class="d-flex justify-content-between align-items-center">
                                <small><?= e($book['author']) ?></small>
                                <small class="text-success fw-bold">
                                    <?= (int) $book['available_copies'] ?> left
                                </small>
                            </div>

                            <div class="d-flex gap-2 mt-2">
                                <a href="<?= e(BASE_URL) ?>/books/detail?id=<?= (int) $book['book_id'] ?>"
                                   class="btn btn-sm rounded-3"
                                   style="border: 1px solid #e2d9bd;">
                                    Details
                                </a>

                                <a href="<?= e(BASE_URL) ?>/borrow/slip"
                                   class="btn btn-sm rounded-3 flex-grow-1 fw-bold"
                                   style="background-color: #f4e51c;">
                                    <i class="bi bi-journal-plus"></i> Borrow
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-4">
                <p class="text-muted">No books found.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
