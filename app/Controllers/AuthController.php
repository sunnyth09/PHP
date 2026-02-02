<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    protected $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
    }

    public function login()
    {
        if (isset($_SESSION['user'])) {
            $this->redirect('/');
        }
        $this->view('auth.login');
    }

    public function processLogin()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByEmail($email);

        if ($user && password_verify($password, $user->password)) {
            if ($user->is_active == 0) {
                $_SESSION['error'] = 'Tài khoản đã bị khóa!';
                $this->redirect('/login');
            }

            $_SESSION['user'] = $user;
            $_SESSION['success'] = 'Đăng nhập thành công!';

            if ($user->role === 'admin') {
                $this->redirect('/admin');
            } else {
                $this->redirect('/');
            }
        } else {
            $_SESSION['error'] = 'Email hoặc mật khẩu không đúng!';
            $this->redirect('/login');
        }
    }

    public function register()
    {
        if (isset($_SESSION['user'])) {
            $this->redirect('/');
        }
        $this->view('auth.register');
    }

    public function processRegister()
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if ($password !== $confirm_password) {
            $_SESSION['error'] = 'Mật khẩu nhập lại không khớp!';
            $this->redirect('/register');
        }

        // Check email exist
        if ($this->userModel->findByEmail($email)) {
            $_SESSION['error'] = 'Email đã tồn tại!';
            $this->redirect('/register');
        }

        // Insert
        try {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $this->userModel->create([
                'name' => $name,
                'email' => $email,
                'password' => $hashed_password
            ]);

            $_SESSION['success'] = 'Đăng ký thành công! Vui lòng đăng nhập.';
            $this->redirect('/login');
        } catch (\Exception $e) {
            $_SESSION['error'] = 'Lỗi hệ thống: ' . $e->getMessage();
            $this->redirect('/register');
        }
    }

    public function logout()
    {
        session_destroy();
        header("Location: /login");
        exit();
    }
}
