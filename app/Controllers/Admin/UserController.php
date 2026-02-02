<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Database;

class UserController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!isset($_SESSION['user']) || $_SESSION['user']->role !== 'admin') {
            $this->redirect('/login');
        }
    }

    public function index()
    {
        $db = Database::getInstance()->getConnection();
        $users = $db->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
        $this->view('admin.users.index', ['users' => $users]);
    }

    public function edit($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        if (!$user) {
            $_SESSION['error'] = 'Người dùng không tồn tại';
            $this->redirect('/admin/users');
        }

        $this->view('admin.users.edit', ['user' => $user]);
    }

    public function update($id)
    {
        $db = Database::getInstance()->getConnection();

        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $role = $_POST['role'] ?? 'user';
        $status = isset($_POST['is_active']) ? 1 : 0;

        // Validation check for existing email
        $check = $db->prepare("SELECT COUNT(*) as count FROM users WHERE email = :email AND id != :id");
        $check->execute(['email' => $email, 'id' => $id]);
        if ($check->fetch()->count > 0) {
            $_SESSION['error'] = 'Email đã tồn tại!';
            $this->redirect("/admin/users/edit/$id");
            return;
        }

        $stmt = $db->prepare("UPDATE users SET name = :name, email = :email, role = :role, is_active = :status WHERE id = :id");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'status' => $status,
            'id' => $id
        ]);

        // Update Password if provided
        if (!empty($_POST['password'])) {
            $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmtPass = $db->prepare("UPDATE users SET password = :pass WHERE id = :id");
            $stmtPass->execute(['pass' => $pass, 'id' => $id]);
        }

        $_SESSION['success'] = 'Cập nhật thành công!';
        $this->redirect('/admin/users');
    }

    public function delete($id)
    {
        $db = Database::getInstance()->getConnection();

        // 1. Get User Role
        $stmt = $db->prepare("SELECT role FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        if (!$user) {
            $_SESSION['error'] = 'Người dùng không tồn tại!';
            $this->redirect('/admin/users');
            return;
        }

        // 2. Prevent Deleting Admins
        if ($user->role === 'admin') {
            $_SESSION['error'] = 'Không được phép xóa tài khoản Admin!';
            $this->redirect('/admin/users');
            return;
        }

        // 3. Delete
        $del = $db->prepare("DELETE FROM users WHERE id = :id");
        $del->execute(['id' => $id]);

        $_SESSION['success'] = 'Xóa người dùng thành công!';
        $this->redirect('/admin/users');
    }

    public function toggleStatus($id)
    {
        $db = Database::getInstance()->getConnection();

        // Check current status
        $stmt = $db->prepare("SELECT is_active FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        if ($user) {
            $newStatus = $user->is_active ? 0 : 1;
            $update = $db->prepare("UPDATE users SET is_active = :status WHERE id = :id");
            $update->execute(['status' => $newStatus, 'id' => $id]);
            $_SESSION['success'] = 'Cập nhật trạng thái thành công!';
        }

        $this->redirect('/admin/users');
    }
}
