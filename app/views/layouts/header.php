<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(isset($title) ? $title : 'PNV Library') ?> | PNV Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/public/assets/css/app.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= e(BASE_URL) ?>/">PNV Library</a>
    <nav class="site-nav" aria-label="Điều hướng chính">
        <a href="<?= e(BASE_URL) ?>/books">Danh mục sách</a>
        <?php if (!empty($_SESSION['user'])): ?>
            <a href="<?= e(BASE_URL) ?>/profile">Hồ sơ</a>
            <form method="post" action="<?= e(BASE_URL) ?>/logout">
                <button class="link-button" type="submit">Đăng xuất</button>
            </form>
        <?php else: ?>
            <a href="<?= e(BASE_URL) ?>/login">Đăng nhập</a>
            <a href="<?= e(BASE_URL) ?>/register">Đăng ký</a>
        <?php endif; ?>
    </nav>
</header>
<main class="page-container container">