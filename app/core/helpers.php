<?php

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function render($view, array $data = [])
{
    $viewFile = APP_ROOT . '/views/' . $view . '.php';

    if (!is_file($viewFile)) {
        throw new RuntimeException('View not found: ' . $view);
    }

    extract($data, EXTR_SKIP);

    require APP_ROOT . '/views/layouts/header.php';
    require $viewFile;
    require APP_ROOT . '/views/layouts/footer.php';
}

function redirect($path)
{
    header('Location: ' . BASE_URL . $path);
    exit;
}