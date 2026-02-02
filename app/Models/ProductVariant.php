<?php

namespace App\Models;

use Core\Model;

class ProductVariant extends Model
{
    protected $table = 'product_variants';

    public function getByProductId($productId)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE product_id = :pid ORDER BY price ASC");
        $stmt->execute(['pid' => $productId]);
        return $stmt->fetchAll();
    }

    public function getByIds($ids)
    {
        if (empty($ids)) return [];
        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $sql = "
            SELECT v.*, p.name as product_name, p.slug, 
            (SELECT image_path FROM product_galleries WHERE product_id = p.id LIMIT 1) as image
            FROM {$this->table} v
            JOIN products p ON v.product_id = p.id
            WHERE v.id IN ($placeholders)
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($ids);
        return $stmt->fetchAll();
    }
}
