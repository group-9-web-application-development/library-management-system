<?php
$autoOpenRegisterModal = isset($_GET['openRegister']) && $_GET['openRegister'] === '1';
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= e(isset($title) ? $title : 'PNV Library') ?> | PNV Library</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS riêng -->
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/public/assets/css/app.css">
</head>
<body>
<header class="w-100 px-4" style="height: 75px; background-color: #101e4b;">

    <div class="row h-100 align-items-center">

        <!-- LOGO: BÊN TRÁI -->
        <div class="col-4">

            <a href="<?= e(BASE_URL) ?>/"
               class="d-flex align-items-center gap-2 text-decoration-none text-white">

                <span class="rounded-circle d-flex align-items-center justify-content-center"
                      style="width: 40px; height: 40px; background-color: #fff6cc;">

                    <i class="bi bi-book-half text-success fs-4"></i>

                </span>

                <span class="fw-bold fs-5">PNV Library</span>

            </a>

        </div>


        <!-- MENU: CHÍNH GIỮA -->
        <div class="col-4 text-center">

            <a href="<?= e(BASE_URL) ?>/"
               class="text-white text-decoration-none fw-bold pb-2 border-bottom border-2"
               style="border-color: #f4e51c !important;">

                Explore Books

            </a>

        </div>


        <!-- BUTTONS: BÊN PHẢI -->
        <div class="col-4 d-flex justify-content-end align-items-center gap-2">

            <?php if (isset($_SESSION['user_id'])): ?>

                <!-- TRƯỜNG HỢP ĐÃ ĐĂNG NHẬP -->

                <a href="<?= e(BASE_URL) ?>/borrow/slip"
                   class="btn rounded-pill fw-bold px-3"
                   style="background-color: #f4e51c; color: #101e4b;">

                    <i class="bi bi-clipboard-list me-1"></i>
                    Borrow Slip

                </a>

                <a href="<?= e(BASE_URL) ?>/borrow/history"
                   class="btn rounded-pill px-3 text-white"
                   style="border: 2px solid #8791ae;">

                    Borrow History

                </a>

                <span class="text-white fw-bold">

                    <i class="bi bi-person-circle"></i>
                    Hi, <?= e($_SESSION['full_name'] ?? 'User') ?>

                </span>

            <form action="<?= e(BASE_URL) ?>/logout"
                method="POST"
                onsubmit="return confirm('Are you sure you want to log out of the system?');">
                <button type="submit"
                        class="btn rounded-pill px-3 fw-bold"
                        style="background-color: white; color: #101e4b;">

                    Logout

                </button>

            </form>
            


            <?php else: ?>

                <!-- TRƯỜNG HỢP CHƯA ĐĂNG NHẬP -->

                <a href="<?= e(BASE_URL) ?>/borrow/slip"
                   class="btn rounded-pill fw-bold px-3"
                   style="background-color: #f4e51c; color: #101e4b;">

                    <i class="bi bi-clipboard-list me-1"></i>
                    Borrow Slip

                </a>

                <a href="<?= e(BASE_URL) ?>/auth/login"
                   class="btn rounded-pill px-3 text-white"
                   style="border: 2px solid #8791ae;">

                    Sign In

                </a>

                <button type="button"
                        class="btn rounded-pill px-3 fw-bold"
                        style="background-color: white; color: #101e4b;"
                        data-bs-toggle="modal"
                        data-bs-target="#registerModal">
                    Sign Up
                </button>

            <?php endif; ?>

        </div>

    </div>

</header>
<?php if (!isset($_SESSION['user_id'])): ?>
    <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-warning-subtle rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 pt-0 pb-4">
                    <?php require APP_ROOT . '/views/auth/register-form.php'; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php if ($autoOpenRegisterModal && !isset($_SESSION['user_id'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modal = document.getElementById('registerModal');
            if (modal && window.bootstrap) {
                window.bootstrap.Modal.getOrCreateInstance(modal).show();
            }
        });
    </script>
<?php endif; ?>
</body>
</html>
