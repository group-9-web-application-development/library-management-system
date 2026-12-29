<?php

class AdminController extends Controller
{
    public function dashboard()
    {
        $this->show('admin/dashboard');
    }

    public function borrows()
    {
        $this->show('admin/borrows/index');
    }

    public function books()
    {
        $this->show('admin/books/index');
    }

    public function bookForm()
    {
        $this->show('admin/books/form');
    }

    public function categories()
    {
        $this->show('admin/categories/index');
    }

    public function members()
    {
        $this->show('admin/members/index');
    }

    private function show($view)
    {
        $this->requireAdmin();
        $this->view($view, ['title' => 'Quản trị thư viện']);
    }
}
