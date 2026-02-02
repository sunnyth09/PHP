<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Database;
use App\Helpers\UploadHelper;

class ProductController extends Controller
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
        $products = $this->db->query("
            SELECT p.*, c.name as category_name,
                   (SELECT image_path FROM product_galleries WHERE product_id = p.id LIMIT 1) as image
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.id DESC
        ")->fetchAll();
        $this->view('admin.products.index', ['products' => $products]);
    }

    public function create()
    {
        // Get data for select box
        $categories = $this->db->query("SELECT * FROM categories")->fetchAll();
        $brands = $this->db->query("SELECT * FROM brands")->fetchAll();

        $this->view('admin.products.create', [
            'categories' => $categories,
            'brands' => $brands
        ]);
    }

    public function store()
    {
        try {
            $this->db->beginTransaction();

            // 1. Insert Core Product
            $name = $_POST['name'] ?? '';
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name))) . '-' . time();
            $desc = $_POST['description'] ?? '';
            $content = $_POST['content'] ?? '';
            $cate_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
            $brand_id = !empty($_POST['brand_id']) ? $_POST['brand_id'] : null;
            $is_active = isset($_POST['is_active']) ? 1 : 0;

            $stmt = $this->db->prepare("
                INSERT INTO products (category_id, brand_id, name, slug, description, content, is_active) 
                VALUES (:cate, :brand, :name, :slug, :desc, :content, :active)
            ");
            $stmt->execute([
                'cate' => $cate_id,
                'brand' => $brand_id,
                'name' => $name,
                'slug' => $slug,
                'desc' => $desc,
                'content' => $content,
                'active' => $is_active
            ]);
            $productId = $this->db->lastInsertId();

            // 2. Insert Variants
            if (isset($_POST['variants']) && is_array($_POST['variants'])) {
                // Validation SKU & Duplicate Attributes (Color + Size)
                $checkSku = $this->db->prepare("SELECT COUNT(*) as count FROM product_variants WHERE sku = :sku");

                // Track temp attributes in this loop to check for duplicates within the submitted form itself
                $submittedAttributes = [];

                foreach ($_POST['variants'] as $v) {
                    $sku = $v['sku'] ?? '';
                    $color = trim($v['color']);
                    $size = trim($v['size']);

                    // 1. Check SKU Uniqueness (Global)
                    if (!empty($sku)) {
                        $checkSku->execute(['sku' => $sku]);
                        if ($checkSku->fetch()->count > 0) {
                            throw new \Exception("Mã kho (SKU) '{$sku}' đã tồn tại! Vui lòng chọn mã khác.");
                        }
                    }

                    // 2. Validate Positive Values
                    if ($v['price'] < 0) {
                        throw new \Exception("Giá sản phẩm không được là số âm (Biến thể {$color} - {$size})!");
                    }
                    if ($v['stock'] < 0) {
                        throw new \Exception("Số lượng tồn kho không được là số âm (Biến thể {$color} - {$size})!");
                    }
                    // Validate Size not starting with '-'
                    if (strpos($size, '-') === 0) {
                        throw new \Exception("Kích thước không được là số âm (Biến thể {$color} - {$size})!");
                    }

                    // 3. Check Duplicate (Color + Size) in the Submitted Form itself
                    // Note: In Create, we don't check DB for duplicate pid+color+size because the product is new and has no variants in DB yet.
                    // We only check if the USER submitted two identical variants in the form.
                    $attrKey = strtolower($color . '-' . $size);
                    if (in_array($attrKey, $submittedAttributes)) {
                        throw new \Exception("Bạn đang nhập trùng 2 biến thể Màu: '{$color}' - Size: '{$size}' trong bảng!");
                    }
                    $submittedAttributes[] = $attrKey;
                }

                $stmtVariant = $this->db->prepare("
                    INSERT INTO product_variants (product_id, sku, color, size, price, stock_quantity) 
                    VALUES (:pid, :sku, :color, :size, :price, :stock)
                ");

                foreach ($_POST['variants'] as $variant) {
                    $sku = !empty($variant['sku']) ? $variant['sku'] : 'SKU-' . $productId . '-' . uniqid();
                    $stmtVariant->execute([
                        'pid' => $productId,
                        'sku' => $sku,
                        'color' => $variant['color'],
                        'size' => $variant['size'],
                        'price' => $variant['price'],
                        'stock' => $variant['stock']
                    ]);
                }
            }

            // 3. Insert Gallery Images
            if (isset($_FILES['gallery']) && !empty($_FILES['gallery']['name'][0])) {
                $uploadedFiles = $_FILES['gallery'];
                $count = count($uploadedFiles['name']);
                $uploadedHashes = [];

                // Check for duplicates within the current upload batch
                for ($i = 0; $i < $count; $i++) {
                    if ($uploadedFiles['error'][$i] == 0) {
                        $newHash = md5_file($uploadedFiles['tmp_name'][$i]);
                        if (in_array($newHash, $uploadedHashes)) {
                            throw new \Exception("Bạn đang tải lên 2 ảnh giống hệt nhau ('" . $uploadedFiles['name'][$i] . "') trong cùng một lần! Vui lòng chỉ chọn 1 lần.");
                        }
                        $uploadedHashes[] = $newHash;
                    }
                }

                // Proceed upload
                $images = UploadHelper::uploadMultiple($_FILES['gallery'], 'products/');
                $stmtImg = $this->db->prepare("INSERT INTO product_galleries (product_id, image_path) VALUES (:pid, :path)");
                foreach ($images as $img) {
                    $stmtImg->execute(['pid' => $productId, 'path' => $img]);
                }
            }

            $this->db->commit();
            $_SESSION['success'] = 'Thêm sản phẩm thành công!';
            $this->redirect('/admin/products');
        } catch (\Exception $e) {
            $this->db->rollBack();
            $_SESSION['error'] = 'Lỗi: ' . $e->getMessage();
            $this->redirect('/admin/products/create');
        }
    }
    public function edit($id)
    {
        // Get Product
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        if (!$product) {
            $_SESSION['error'] = 'Sản phẩm không tồn tại';
            $this->redirect('/admin/products');
        }

        // Get Variants
        $stmtVar = $this->db->prepare("SELECT * FROM product_variants WHERE product_id = :pid");
        $stmtVar->execute(['pid' => $id]);
        $variants = $stmtVar->fetchAll();

        // Get Galleries
        $stmtGal = $this->db->prepare("SELECT * FROM product_galleries WHERE product_id = :pid");
        $stmtGal->execute(['pid' => $id]);
        $galleries = $stmtGal->fetchAll();

        // Get Data
        $categories = $this->db->query("SELECT * FROM categories")->fetchAll();
        $brands = $this->db->query("SELECT * FROM brands")->fetchAll();

        $this->view('admin.products.edit', [
            'product' => $product,
            'variants' => $variants,
            'galleries' => $galleries,
            'categories' => $categories,
            'brands' => $brands
        ]);
    }

    public function update($id)
    {
        try {
            $this->db->beginTransaction();

            $name = $_POST['name'] ?? '';
            $desc = $_POST['description'] ?? '';
            $content = $_POST['content'] ?? '';
            $cate_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
            $brand_id = !empty($_POST['brand_id']) ? $_POST['brand_id'] : null;
            $is_active = isset($_POST['is_active']) ? 1 : 0;

            $stmt = $this->db->prepare("
                UPDATE products 
                SET category_id = :cate, brand_id = :brand, name = :name, 
                    description = :desc, content = :content, is_active = :active
                WHERE id = :id
            ");
            $stmt->execute([
                'cate' => $cate_id,
                'brand' => $brand_id,
                'name' => $name,
                'desc' => $desc,
                'content' => $content,
                'active' => $is_active,
                'id' => $id
            ]);

            // Handle Variants Update/Insert/Delete
            // Simple approach: if variants sent, remove old and re-add (easier for sync) or selective update. 
            // For simplicity in this scope: Delete all and Insert New is easier but resets IDs. 
            // Better: update existing if ID present, insert new if no ID.

            // Let's implement Delete All + Re-insert for simplicity unless user wants to keep variant history clearly
            // CAUTION: This changes variant IDs which might affect orders if referenced by ID. 
            // Assuming no Order table yet links to variant_id, this is safe. 
            // BUT: Better to keep it safe.

            // Allow deleting specific variants via JS in frontend, here we process the list.

            // Correct approach:
            // 1. Get existing variant IDs
            // 2. Diff with submitted IDs to delete removed ones
            // 3. Update/Insert others

            $existingVars = $this->db->prepare("SELECT id FROM product_variants WHERE product_id = :id");
            $existingVars->execute(['id' => $id]);
            $oldIds = $existingVars->fetchAll(\PDO::FETCH_COLUMN);

            $submittedIds = [];

            if (isset($_POST['variants']) && is_array($_POST['variants'])) {
                // Validation SKU & Duplicate Attributes (Color + Size)
                $checkSku = $this->db->prepare("SELECT COUNT(*) as count FROM product_variants WHERE sku = :sku AND id != :id");
                $checkAttr = $this->db->prepare("SELECT COUNT(*) as count FROM product_variants WHERE product_id = :pid AND color = :color AND size = :size AND id != :id");

                // Track temp attributes in this loop to check for duplicates within the submitted form itself
                $submittedAttributes = [];

                foreach ($_POST['variants'] as $v) {
                    $sku = $v['sku'] ?? '';
                    $color = trim($v['color']);
                    $size = trim($v['size']);
                    $currentId = !empty($v['id']) ? $v['id'] : 0;

                    // 1. Check SKU Uniqueness (Global)
                    if (!empty($sku)) {
                        $checkSku->execute(['sku' => $sku, 'id' => $currentId]);
                        if ($checkSku->fetch()->count > 0) {
                            throw new \Exception("Mã SKU '{$sku}' đã tồn tại!");
                        }
                    }

                    // 2. Validate Positive Values
                    if ($v['price'] < 0) {
                        throw new \Exception("Giá sản phẩm không được là số âm (Biến thể {$color} - {$size})!");
                    }
                    if ($v['stock'] < 0) {
                        throw new \Exception("Số lượng tồn kho không được là số âm (Biến thể {$color} - {$size})!");
                    }
                    // Validate Size not starting with '-'
                    if (strpos($size, '-') === 0) {
                        throw new \Exception("Kích thước không được là số âm (Biến thể {$color} - {$size})!");
                    }

                    // 3. Check Duplicate (Color + Size) in Database
                    $checkAttr->execute(['pid' => $id, 'color' => $color, 'size' => $size, 'id' => $currentId]);
                    if ($checkAttr->fetch()->count > 0) {
                        throw new \Exception("Biến thể Màu: '{$color}' - Size: '{$size}' đã tồn tại trong sản phẩm này!");
                    }

                    // 4. Check Duplicate (Color + Size) in the Submitted Form itself (Client side might fail validation)
                    $attrKey = strtolower($color . '-' . $size);
                    if (in_array($attrKey, $submittedAttributes)) {
                        throw new \Exception("Bạn đang nhập trùng 2 biến thể Màu: '{$color}' - Size: '{$size}' trong bảng!");
                    }
                    $submittedAttributes[] = $attrKey;
                }

                $stmtInst = $this->db->prepare("INSERT INTO product_variants (product_id, sku, color, size, price, stock_quantity) VALUES (:pid, :sku, :color, :size, :price, :stock)");
                $stmtUpd = $this->db->prepare("UPDATE product_variants SET sku=:sku, color=:color, size=:size, price=:price, stock_quantity=:stock WHERE id=:vid");

                foreach ($_POST['variants'] as $v) {
                    $sku = !empty($v['sku']) ? $v['sku'] : 'SKU-' . $id . '-' . uniqid();

                    if (!empty($v['id'])) {
                        // Update
                        $stmtUpd->execute([
                            'sku' => $sku,
                            'color' => $v['color'],
                            'size' => $v['size'],
                            'price' => $v['price'],
                            'stock' => $v['stock'],
                            'vid' => $v['id']
                        ]);
                        $submittedIds[] = $v['id'];
                    } else {
                        // Insert
                        $stmtInst->execute([
                            'pid' => $id,
                            'sku' => $sku,
                            'color' => $v['color'],
                            'size' => $v['size'],
                            'price' => $v['price'],
                            'stock' => $v['stock']
                        ]);
                    }
                }
            }

            // Delete removed variants
            $toDelete = array_diff($oldIds, $submittedIds);
            if (!empty($toDelete)) {
                $placeholders = implode(',', array_fill(0, count($toDelete), '?'));
                $stmtDel = $this->db->prepare("DELETE FROM product_variants WHERE id IN ($placeholders)");
                $stmtDel->execute(array_values($toDelete));
            }

            // Handle Galleries
            // Handle Galleries
            if (isset($_FILES['gallery']) && !empty($_FILES['gallery']['name'][0])) {

                // Get HASHES of existing images to avoid re-reading files repeatedly if possible,
                // but we only have paths in DB. We must check files.
                $stmtGetImages = $this->db->prepare("SELECT image_path FROM product_galleries WHERE product_id = :pid");
                $stmtGetImages->execute(['pid' => $id]);
                $existingImages = $stmtGetImages->fetchAll(\PDO::FETCH_COLUMN);

                $uploadedFiles = $_FILES['gallery'];
                $count = count($uploadedFiles['name']);
                $currentBatchHashes = [];

                for ($i = 0; $i < $count; $i++) {
                    if ($uploadedFiles['error'][$i] == 0) {
                        $tmpPath = $uploadedFiles['tmp_name'][$i];
                        $newHash = md5_file($tmpPath);

                        // 1. Check against ITSELF (Batch duplicates)
                        if (in_array($newHash, $currentBatchHashes)) {
                            throw new \Exception("Bạn đang tải lên 2 ảnh giống hệt nhau ('" . $uploadedFiles['name'][$i] . "') trong cùng một lần! Vui lòng chỉ chọn 1 lần.");
                        }
                        $currentBatchHashes[] = $newHash;

                        // 2. Check against DATABASE (Existing images)
                        foreach ($existingImages as $existingPath) {
                            // Construct real path. Support both old /var/www check and new /products/ check
                            // Path in DB might be '/products/abc.jpg'
                            $realExistingPath = __DIR__ . '/../../public' . $existingPath;

                            if (file_exists($realExistingPath)) {
                                if (md5_file($realExistingPath) === $newHash) {
                                    throw new \Exception("Ảnh '" . $uploadedFiles['name'][$i] . "' đã tồn tại trong sản phẩm này!");
                                }
                            }
                        }
                    }
                }

                // Proceed to upload
                $images = UploadHelper::uploadMultiple($_FILES['gallery'], 'products/');
                $stmtImg = $this->db->prepare("INSERT INTO product_galleries (product_id, image_path) VALUES (:pid, :path)");
                foreach ($images as $img) {
                    $stmtImg->execute(['pid' => $id, 'path' => $img]);
                }
            }

            // Delete gallery images if requested (via checkboxes in edit form)
            if (isset($_POST['delete_images']) && is_array($_POST['delete_images'])) {
                $placeholders = implode(',', array_fill(0, count($_POST['delete_images']), '?'));
                $stmtDelImg = $this->db->prepare("DELETE FROM product_galleries WHERE id IN ($placeholders)");
                $stmtDelImg->execute(array_values($_POST['delete_images']));
            }

            $this->db->commit();
            $_SESSION['success'] = 'Cập nhật sản phẩm thành công!';
            $this->redirect('/admin/products');
        } catch (\Exception $e) {
            $this->db->rollBack();
            $_SESSION['error'] = 'Lỗi: ' . $e->getMessage();
            $this->redirect("/admin/products/edit/$id");
        }
    }

    public function delete($id)
    {
        $this->db->beginTransaction();
        try {
            // Delete variants
            $this->db->prepare("DELETE FROM product_variants WHERE product_id = :id")->execute(['id' => $id]);
            // Delete galleries
            $this->db->prepare("DELETE FROM product_galleries WHERE product_id = :id")->execute(['id' => $id]);
            // Delete product
            $this->db->prepare("DELETE FROM products WHERE id = :id")->execute(['id' => $id]);

            $this->db->commit();
            $_SESSION['success'] = 'Xóa sản phẩm thành công!';
        } catch (\Exception $e) {
            $this->db->rollBack();
            $_SESSION['error'] = 'Lỗi: ' . $e->getMessage();
        }
        $this->redirect('/admin/products');
    }
    public function deleteGallery($id)
    {
        // 1. Get Image Path
        $stmt = $this->db->prepare("SELECT image_path FROM product_galleries WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $image = $stmt->fetch();

        if ($image) {
            // 2. Remove File
            $filePath = __DIR__ . '/../../public' . $image->image_path;
            if (file_exists($filePath)) {
                unlink($filePath);
            }

            // 3. Delete Record
            $this->db->prepare("DELETE FROM product_galleries WHERE id = :id")->execute(['id' => $id]);
            $_SESSION['success'] = 'Đã xóa ảnh!';
        }

        // Return back
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
}
