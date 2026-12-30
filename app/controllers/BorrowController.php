<?php

class BorrowController extends Controller
{
   public function slip()
{
    if (!isset($_SESSION['user'])) {
        redirect('/register');
    }

    $this->view('borrow/slip', ['title' => 'Phiếu mượn']);
}
}
