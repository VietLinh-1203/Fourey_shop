<?php
class Checkout extends Controller
{
    // /checkout  (trang đặt hàng - dat-hang)
    public function index()
    {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            $this->redirect('cart');
        }
        $categoryModel = $this->model('Category');

        // Lấy thông tin user đầy đủ (có địa chỉ) để tự điền form
        $sessionUser = currentUser();
        $fullUser = $sessionUser;
        if ($sessionUser) {
            $userModel = $this->model('User');
            $fullUser  = $userModel->find((int)$sessionUser['id']) ?: $sessionUser;
        }

        $this->view('checkout/index', [
            'pageTitle'   => 'Đặt hàng - FOUREYSHOP',
            'cart'        => $cart,
            'categories'  => $categoryModel->all(),
            'errors'      => $_SESSION['checkout_errors'] ?? [],
            'old'         => $_SESSION['checkout_old'] ?? [],
            'profileUser' => $fullUser,
        ]);
        unset($_SESSION['checkout_errors'], $_SESSION['checkout_old']);
    }

    // POST: tạo đơn
    public function place()
    {
        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) $this->redirect('cart');

        $data = [
            'customer_name'  => trim($_POST['name'] ?? ''),
            'customer_phone' => trim($_POST['phone'] ?? ''),
            'customer_email' => trim($_POST['email'] ?? ''),
            'address'        => trim($_POST['address'] ?? ''),
            'note'           => trim($_POST['note'] ?? ''),
            'payment_method' => $_POST['payment'] ?? 'cod',
        ];

        $errors = [];
        if ($data['customer_name'] === '')  $errors['name'] = 'Vui lòng nhập họ tên';
        if (!preg_match('/^[0-9]{9,11}$/', $data['customer_phone'])) $errors['phone'] = 'Số điện thoại không hợp lệ';
        if ($data['address'] === '')        $errors['address'] = 'Vui lòng nhập địa chỉ giao hàng';

        if ($errors) {
            $_SESSION['checkout_errors'] = $errors;
            $_SESSION['checkout_old']    = $data;
            $this->redirect('checkout');
        }

        // Kiểm tra tồn kho trước khi đặt hàng (đối chiếu thực tế trong DB)
        $productModel = $this->model('Product');
        $stockErrors  = [];
        foreach ($cart as $id => $item) {
            $product = $productModel->find((int)$id);
            $available = $product ? (int)$product['stock'] : 0;
            if (!$product || $available <= 0) {
                $stockErrors[] = $item['name'] . ' đã hết hàng';
            } elseif ((int)$item['quantity'] > $available) {
                $stockErrors[] = $item['name'] . ' chỉ còn ' . $available . ' sản phẩm';
            }
        }
        if ($stockErrors) {
            $_SESSION['checkout_errors'] = ['stock' => implode('. ', $stockErrors)];
            $_SESSION['checkout_old']    = $data;
            $this->redirect('checkout');
        }

        $data['user_id'] = currentUser()['id'] ?? null;
        $data['total']   = cartTotal();

        $orderModel = $this->model('Order');
        try {
            $orderId = $orderModel->create($data, $cart);
        } catch (RuntimeException $e) {
            // Hết hàng ngay trước khi chốt đơn (có người mua trước)
            $_SESSION['checkout_errors'] = ['stock' => 'Một số sản phẩm vừa hết hàng, vui lòng kiểm tra lại giỏ hàng'];
            $_SESSION['checkout_old']    = $data;
            $this->redirect('checkout');
        }

        $_SESSION['cart'] = [];
        $this->redirect('checkout/success/' . $orderId);
    }

    // /checkout/success/{id}
    public function success($id = 0)
    {
        $orderModel    = $this->model('Order');
        $categoryModel = $this->model('Category');
        $order = $orderModel->find((int)$id);
        if (!$order) $this->redirect('');
        $this->view('checkout/success', [
            'pageTitle'  => 'Đặt hàng thành công - FOUREYSHOP',
            'order'      => $order,
            'categories' => $categoryModel->all(),
        ]);
    }

    // /checkout/quote/{id} - Bảng báo giá (in được)
    public function quote($id = 0)
    {
        $orderModel = $this->model('Order');
        $order = $orderModel->find((int)$id);
        if (!$order) $this->redirect('');
        $this->view('checkout/quote', [
            'pageTitle' => 'Bảng báo giá #' . (int)$id . ' - FOUREYSHOP',
            'order'     => $order,
        ], false);
    }

    // /checkout/warranty/{id} - Phiếu bảo hành (in được)
    public function warranty($id = 0)
    {
        $orderModel = $this->model('Order');
        $order = $orderModel->find((int)$id);
        if (!$order) $this->redirect('');
        $this->view('checkout/warranty', [
            'pageTitle' => 'Phiếu bảo hành #' . (int)$id . ' - FOUREYSHOP',
            'order'     => $order,
        ], false);
    }
}
