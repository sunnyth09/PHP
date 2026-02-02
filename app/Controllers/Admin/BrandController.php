<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Database;
use App\Helpers\UploadHelper;

class BrandController extends Controller
{
    private $db;

    public function __construct()
    {
        parent::__construct();
        if (!isset($_SESSION['user']) || $_SESSION['user']->role !== 'admin') {
            $this->redirect('/login');
        }
        $this->db = Database::getInstance()->getConnection();
    }

    public function index()
    {
        $brands = $this->db->query("SELECT * FROM brands ORDER BY id DESC")->fetchAll();
        $this->view('admin.brands.index', ['brands' => $brands]);
    }

    public function create()
    {
        $this->view('admin.brands.create');
    }

    public function store()
    {
        $name = $_POST['name'] ?? '';
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));

        $logo = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
            $logo = UploadHelper::upload($_FILES['logo'], 'brands/');
        }

        $stmt = $this->db->prepare("INSERT INTO brands (name, slug, logo) VALUES (:name, :slug, :logo)");
        $stmt->execute(['name' => $name, 'slug' => $slug, 'logo' => $logo]);

        $_SESSION['success'] = 'Thêm thương hiệu thành công!';
        $this->redirect('/admin/brands');
    }
    public function edit($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM brands WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $brand = $stmt->fetch();

        if (!$brand) {
            $_SESSION['error'] = 'Thương hiệu không tồn tại';
            $this->redirect('/admin/brands');
        }

        $this->view('admin.brands.edit', ['brand' => $brand]);
    }

    public function update($id)
    {
        $name = $_POST['name'] ?? '';
        $slug = $_POST['slug'] ?? '';
        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        }

        $logo = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
            $logo = UploadHelper::upload($_FILES['logo'], 'brands/');
        }

        if ($logo) {
            $stmt = $this->db->prepare("UPDATE brands SET name = :name, slug = :slug, logo = :logo WHERE id = :id");
            $stmt->execute(['name' => $name, 'slug' => $slug, 'logo' => $logo, 'id' => $id]);
        } else {
            $stmt = $this->db->prepare("UPDATE brands SET name = :name, slug = :slug WHERE id = :id");
            $stmt->execute(['name' => $name, 'slug' => $slug, 'id' => $id]);
        }

        $_SESSION['success'] = 'Cập nhật thương hiệu thành công!';
        $this->redirect('/admin/brands');
    }

    public function delete($id)
    {
        // Check if used in products
        $check = $this->db->prepare("SELECT COUNT(*) as count FROM products WHERE brand_id = :id");
        $check->execute(['id' => $id]);
        if ($check->fetch()->count > 0) {
            $_SESSION['error'] = 'Không thể xóa thương hiệu đã có sản phẩm!';
            $this->redirect('/admin/brands');
            return;
        }

        $stmt = $this->db->prepare("DELETE FROM brands WHERE id = :id");
        $stmt->execute(['id' => $id]);

        $_SESSION['success'] = 'Xóa thương hiệu thành công!';
        $this->redirect('/admin/brands');
    }
}
