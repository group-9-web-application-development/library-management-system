<?php

class Controller
{
    protected function view($name, array $data = [])
    {
        render($name, $data);
    }

    protected function requireLogin()
    {
        if (empty($_SESSION['user'])) {
            redirect('/login');
        }
    }

    protected function requireAdmin()
    {
        $this->requireLogin();

        if ((int) ($_SESSION['user']['role_id'] ?? 0) !== 1) {
            http_response_code(403);
            $this->view('errors/403', ['title' => 'Không có quyền truy cập']);
            exit;
        }
    }
}
