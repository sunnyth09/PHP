<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\ProductVariant;

class CartController extends Controller
{
    protected $variantModel;

    public function __construct()
    {
        parent::__construct();
        $this->variantModel = new ProductVariant();
    }

    public function index()
    {
        $cart = $_SESSION['cart'] ?? [];
        $cartItems = [];
        $totalAmount = 0;

        if (!empty($cart)) {
            // Get all variant IDs from cart
            $ids = array_keys($cart);
            $variants = $this->variantModel->getByIds($ids);

            foreach ($variants as $variant) {
                $qty = $cart[$variant->id] ?? 0;

                // Note: stock_quantity isn't always part of variant query by default in some systems, 
                // but our Model query includes 'v.*' so it should be there.

                // Validate stock just in case
                if (isset($variant->stock_quantity) && $qty > $variant->stock_quantity) {
                    $qty = $variant->stock_quantity;
                }

                $cartItems[] = [
                    'id' => $variant->id,
                    'name' => $variant->product_name,
                    'slug' => $variant->slug,
                    'image' => $variant->image,
                    'color' => $variant->color,
                    'size' => $variant->size,
                    'price' => $variant->price,
                    'quantity' => $qty,
                    'subtotal' => $variant->price * $qty,
                    'max_stock' => $variant->stock_quantity ?? 100 // fallback if not set
                ];
                $totalAmount += ($variant->price * $qty);
            }
        }

        $this->view('client.cart.index', [
            'cartItems' => $cartItems,
            'totalAmount' => $totalAmount,
            'title' => 'Giỏ hàng của bạn'
        ]);
    }

    public function add()
    {
        $variantId = $_POST['variant_id'] ?? null;
        $quantity = (int)($_POST['quantity'] ?? 1);

        if ($variantId && $quantity > 0) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if (isset($_SESSION['cart'][$variantId])) {
                $_SESSION['cart'][$variantId] += $quantity;
            } else {
                $_SESSION['cart'][$variantId] = $quantity;
            }

            $_SESSION['success'] = 'Đã thêm vào giỏ hàng!';
        }

        header('Location: ' . $_SERVER['HTTP_REFERER']);
    }

    public function update()
    {
        if (isset($_POST['quantity']) && is_array($_POST['quantity'])) {
            foreach ($_POST['quantity'] as $vid => $qty) {
                $qty = (int)$qty;
                if ($qty > 0) {
                    $_SESSION['cart'][$vid] = $qty;
                } else {
                    unset($_SESSION['cart'][$vid]);
                }
            }
            $_SESSION['success'] = 'Cập nhật giỏ hàng thành công!';
        }
        $this->redirect('/cart');
    }

    public function remove($id)
    {
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
            $_SESSION['success'] = 'Đã xóa sản phẩm khỏi giỏ hàng!';
        }
        $this->redirect('/cart');
    }
}
