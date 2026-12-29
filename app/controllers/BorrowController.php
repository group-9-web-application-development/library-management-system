<?php

class BorrowController extends Controller
{
    public function slip()
    {
        $this->requireLogin();
        $this->view('borrow/slip', ['title' => 'Phiếu mượn']);
    }
}
