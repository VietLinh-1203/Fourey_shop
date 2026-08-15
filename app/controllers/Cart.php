<?php
class Cart extends Controller
{
    // Trang giỏ hàng
    public function index()
    {
        $categoryModel = $this->model('Category');
        $this->view('cart/index', [
            'pageTitle'  => 'Giỏ hàng - FOUREYSHOP',
            'cart'       => $_SESSION['cart'] ?? [],
            'categories' => $categoryModel->all(),
        ]);
    }

    // POST: thêm vào giỏ (AJAX)
    public function add()
    {
        $id  = (int)($_POST['id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        $productModel = $this->model('Product');
        $product = $productModel->find($id);
        if (!$product) $this->json(['ok' => false, 'message' => 'Sản phẩm không tồn tại']);

        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $qty;
        } else {
            $_SESSION['cart'][$id] = [
                'id'       => $product['id'],
                'name'     => $product['name'],
                'slug'     => $product['slug'],
                'price'    => (int)$product['price'],
                'image'    => $product['image'],
                'quantity' => $qty,
            ];
        }
        $this->json(['ok' => true, 'count' => cartCount(), 'message' => 'Đã thêm vào giỏ hàng']);
    }

    // POST: cập nhật số lượng
    public function update()
    {
        $id  = (int)($_POST['id'] ?? 0);
        $qty = (int)($_POST['quantity'] ?? 1);
        if (isset($_SESSION['cart'][$id])) {
            if ($qty <= 0) unset($_SESSION['cart'][$id]);
            else $_SESSION['cart'][$id]['quantity'] = $qty;
        }
        $this->json(['ok' => true, 'count' => cartCount(), 'total' => cartTotal(), 'totalText' => formatPrice(cartTotal())]);
    }

    // GET: xoá 1 sản phẩm
    public function remove($id = 0)
    {
        unset($_SESSION['cart'][(int)$id]);
        $this->redirect('cart');
    }

    public function clear()
    {
        $_SESSION['cart'] = [];
        $this->redirect('cart');
    }
}
