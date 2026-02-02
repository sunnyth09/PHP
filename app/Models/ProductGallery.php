<?php

namespace App\Models;

use Core\Model;

class ProductGallery extends Model
{
    protected $table = 'product_galleries';

    public function getByProductId($productId)
    {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE product_id = :pid");
        $stmt->execute(['pid' => $productId]);
        return $stmt->fetchAll();
    }
}
