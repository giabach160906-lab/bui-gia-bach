<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Order.php';

class OrderController extends Controller
{
    // Form đặt hàng
    public function checkout(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            $this->flash('warning', 'Giỏ hàng đang trống.');
            $this->redirect('cart');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        $this->render('order/checkout', ['cart' => $cart, 'total' => $total]);
    }

    // Xử lý đặt hàng
    public function place(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('cart');
        }

        $cart = $_SESSION['cart'] ?? [];
        $name = trim($_POST['customer_name'] ?? '');

        if (empty($cart)) {
            $this->flash('warning', 'Giỏ hàng đang trống.');
            $this->redirect('cart');
        }
        if ($name === '') {
            $this->flash('danger', 'Vui lòng nhập tên khách hàng.');
            $this->redirect('order', 'checkout');
        }

        // Tính lại tổng tiền theo giá trong CSDL (không tin dữ liệu session)
        $productModel = new Product();
        $total = 0;
        foreach ($cart as $item) {
            $p = $productModel->find((int) $item['id']);
            if (!$p) {
                continue;
            }
            $total += $p['price'] * $item['qty'];
        }

        $orderId = (new Order())->create($name, $total);

        unset($_SESSION['cart']);
        $_SESSION['last_order'] = ['id' => $orderId, 'name' => $name, 'total' => $total];

        $this->redirect('order', 'success');
    }

    // Thông báo thành công
    public function success(): void
    {
        $order = $_SESSION['last_order'] ?? null;
        if (!$order) {
            $this->redirect('product');
        }
        unset($_SESSION['last_order']);
        $this->render('order/success', ['order' => $order]);
    }
}
