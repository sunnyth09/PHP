<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Database;

class CategoryController extends Controller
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
        $categories = $db->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
        $this->view('admin.categories.index', ['categories' => $categories]);
    }

    public function create()
    {
        $this->view('admin.categories.create');
    }

    public function store()
    {
        $name = $_POST['name'] ?? '';
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO categories (name, slug) VALUES (:name, :slug)");
        $stmt->execute(['name' => $name, 'slug' => $slug]);

        $_SESSION['success'] = 'Thêm danh mục thành công!';
        $this->redirect('/admin/categories');
    }
    public function edit($id)
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $category = $stmt->fetch();

        if (!$category) {
            $_SESSION['error'] = 'Danh mục không tồn tại';
            $this->redirect('/admin/categories');
        }

        $this->view('admin.categories.edit', ['category' => $category]);
    }

    public function update($id)
    {
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';

        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        }

        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE categories SET name = :name, slug = :slug WHERE id = :id");
        $stmt->execute(['name' => $name, 'slug' => $slug, 'id' => $id]);

        $_SESSION['success'] = 'Cập nhật danh mục thành công!';
        $this->redirect('/admin/categories');
    }

    public function delete($id)
    {
        $db = Database::getInstance()->getConnection();

        // Check if used in products
        $check = $db->prepare("SELECT COUNT(*) as count FROM products WHERE category_id = :id");
        $check->execute(['id' => $id]);
        if ($check->fetch()->count > 0) {
            $_SESSION['error'] = 'Không thể xóa danh mục đã có sản phẩm!';
            $this->redirect('/admin/categories');
            return;
        }

        $stmt = $db->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);

        $_SESSION['success'] = 'Xóa danh mục thành công!';
        $this->redirect('/admin/categories');
    }
}
