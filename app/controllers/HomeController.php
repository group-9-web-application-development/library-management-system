<?php

class HomeController extends Controller
{
    public function index()
{
    $book = new Book();
    $books = $book->getAllBooks();

    $this->view('Home/index', [
        'title' => 'Danh mục sách',
        'books' => $books,
    ]);
}
}
