<?php

namespace App\Controllers;

use Core\Controller;
use Core\Database;


class HomeController extends Controller
{
    public function index()
    {
        $productModel = new \App\Models\Product();
        $products = $productModel->getLatestProducts(4);

        $data = [
            'products' => $products,
            'title' => 'Trang chủ - Ocean Store'
        ];
        $this->view('client.home', $data);
    }
}
