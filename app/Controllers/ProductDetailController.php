<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductGallery;

class ProductDetailController extends Controller
{
    protected $productModel;
    protected $variantModel;
    protected $galleryModel;

    public function __construct()
    {
        parent::__construct();
        $this->productModel = new Product();
        $this->variantModel = new ProductVariant();
        $this->galleryModel = new ProductGallery();
    }

    public function show($slug)
    {
        // 1. Get Product Info (Active only)
        $product = $this->productModel->getDetail($slug);

        if (!$product) {
            // Not found or Inactive
            header("HTTP/1.0 404 Not Found");
            echo "<h1>Sản phẩm không tồn tại hoặc đã bị ẩn.</h1>";
            return;
        }

        // 2. Update View Count
        $this->productModel->incrementViewCount($product->id);

        // 3. Get Variants
        $variants = $this->variantModel->getByProductId($product->id);

        // 4. Get Galleries
        $galleries = $this->galleryModel->getByProductId($product->id);

        // 5. Get Related Products (Same category, Exclude current)
        $related = $this->productModel->getRelated($product->category_id, $product->id);

        $data = [
            'product' => $product,
            'variants' => $variants,
            'galleries' => $galleries,
            'related' => $related,
            'title' => $product->name . ' - Ocean Store'
        ];

        $this->view('client.product_detail', $data);
    }
}
