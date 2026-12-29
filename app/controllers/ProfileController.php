<?php

class ProfileController extends Controller
{
    public function index()
    {
        $this->requireLogin();
        $this->view('profile/index', ['title' => 'Hồ sơ cá nhân']);
    }

    public function history()
    {
        $this->requireLogin();
        $this->view('profile/history', ['title' => 'Lịch sử mượn']);
    }
}
