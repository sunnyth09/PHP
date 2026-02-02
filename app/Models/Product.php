<?php

namespace App\Models;

use Core\Model;

class Product extends Model
{
    protected $table = 'products';

    public function getLatestProducts($limit = 4)
    {
        $sql = "
            SELECT p.*, 
                   (SELECT MIN(price) FROM product_variants WHERE product_id = p.id) as min_price,
                   (SELECT MAX(price) FROM product_variants WHERE product_id = p.id) as max_price,
                   (SELECT image_path FROM product_galleries WHERE product_id = p.id LIMIT 1) as image
            FROM {$this->table} p
            WHERE p.is_active = 1
            ORDER BY p.id DESC
            LIMIT :limit
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getDetail($slug)
    {
        $sql = "
            SELECT p.*, c.name as category_name, b.name as brand_name 
            FROM {$this->table} p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN brands b ON p.brand_id = b.id
            WHERE p.slug = :slug AND p.is_active = 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch();
    }

    public function incrementViewCount($id)
    {
        $sql = "UPDATE {$this->table} SET view_count = view_count + 1 WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getRelated($categoryId, $excludeId, $limit = 4)
    {
        $sql = "
            SELECT p.*, (SELECT image_path FROM product_galleries WHERE product_id = p.id LIMIT 1) as image 
            FROM {$this->table} p
            WHERE p.category_id = :cid AND p.id != :pid AND p.is_active = 1
            LIMIT :limit
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':cid', $categoryId);
        $stmt->bindValue(':pid', $excludeId);
        $stmt->bindValue(':limit', (int)$limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function filter($params)
    {
        $sql = "SELECT DISTINCT p.*, 
                (SELECT image_path FROM product_galleries WHERE product_id = p.id LIMIT 1) as image,
                (SELECT MIN(price) FROM product_variants WHERE product_id = p.id) as min_price,
                (SELECT MAX(price) FROM product_variants WHERE product_id = p.id) as max_price
                FROM {$this->table} p
                LEFT JOIN product_variants v ON p.id = v.product_id
                WHERE p.is_active = 1";

        $sqlParams = [];

        if (!empty($params['keyword'])) {
            $keyword = trim($params['keyword']);
            $sql .= " AND p.name LIKE :keyword";
            $sqlParams['keyword'] = "%$keyword%";
        }

        if (!empty($params['category'])) {
            $sql .= " AND p.category_id = :cate";
            $sqlParams['cate'] = $params['category'];
        }

        if (!empty($params['brand'])) {
            $sql .= " AND p.brand_id = :brand";
            $sqlParams['brand'] = $params['brand'];
        }

        if (!empty($params['min_price'])) {
            $sql .= " AND v.price >= :min_price";
            $sqlParams['min_price'] = $params['min_price'];
        }

        if (!empty($params['max_price'])) {
            $sql .= " AND v.price <= :max_price";
            $sqlParams['max_price'] = $params['max_price'];
        }

        $sql .= " ORDER BY p.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($sqlParams);
        return $stmt->fetchAll();
    }
}
