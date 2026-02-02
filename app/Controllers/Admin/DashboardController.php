<?php

namespace App\Controllers\Admin;

use Core\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']->role !== 'admin') {
            $_SESSION['error'] = 'Bạn không có quyền truy cập!';
            $this->redirect('/login');
        }
        $data = ['title' => 'Dashboard'];
        $this->view('admin.dashboard', $data);
    }
}
