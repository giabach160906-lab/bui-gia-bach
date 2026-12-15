<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Product.php';

class CartController extends Controller
{
    // Trang giỏ hàng
    public function index(): void
    {
        $cart  = $_SESSION['cart'] ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        $this->render('cart/index', ['cart' => $cart, 'total' => $total]);
    }

    // Thêm vào giỏ (cộng dồn nếu đã có)
    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('product');
        }

        $id  = (int) ($_POST['id'] ?? 0);
        $qty = max(1, (int) ($_POST['qty'] ?? 1));

        $product = (new Product())->find($id);
        if (!$product) {
            $this->flash('danger', 'Sản phẩm không tồn tại.');
            $this->redirect('product');
        }

        $current = $_SESSION['cart'][$id]['qty'] ?? 0;
        $newQty  = $current + $qty;

        if ($newQty > $product['quantity']) {
            $this->flash('warning', "Chỉ còn {$product['quantity']} sản phẩm \"{$product['name']}\" trong kho.");
            $this->redirect('product');
        }

        $_SESSION['cart'][$id] = [
            'id'    => $product['id'],
            'name'  => $product['name'],
            'price' => (float) $product['price'],
            'image' => $product['image'] ?? '',
            'qty'   => $newQty,
        ];

        $this->flash('success', "Đã thêm \"{$product['name']}\" vào giỏ hàng.");
        $this->redirect('product');
    }

    // Xóa một sản phẩm khỏi giỏ
    public function remove(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id'] ?? 0);
            unset($_SESSION['cart'][$id]);
            $this->flash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        }
        $this->redirect('cart');
    }
}
