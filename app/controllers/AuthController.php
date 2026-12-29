<?php

class AuthController extends Controller
{
    public function login()
    {
        $this->view('auth/login', ['title' => 'Đăng nhập']);
    }

    public function register()
    {
        $this->view('auth/register', ['title' => 'Đăng ký']);
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        redirect('/');
    }
}
