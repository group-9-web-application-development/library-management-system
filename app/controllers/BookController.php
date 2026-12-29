<?php

class BookController extends Controller
{
    public function index()
    {
        $this->view('books/index', ['title' => 'Danh mục sách']);
    }

    public function detail()
    {
        $this->view('books/detail', ['title' => 'Chi tiết sách']);
    }
}
