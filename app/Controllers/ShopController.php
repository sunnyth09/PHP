<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ShopController extends Controller
{
    protected $productModel;
    protected $categoryModel;
    protected $brandModel;

    public function __construct()
    {
        parent::__construct();
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->brandModel = new Brand();
    }

    public function index()
    {
        // 1. Get Categories & Brands for Sidebar
        $categories = $this->categoryModel->all();
        $brands = $this->brandModel->all();

        // 2. Get Products using Filter
        $products = $this->productModel->filter($_GET);

        $data = [
            'products' => $products,
            'categories' => $categories,
            'brands' => $brands,
            'title' => 'Cửa hàng - Tất cả sản phẩm'
        ];

        $this->view('client.shop.index', $data);
    }
}
