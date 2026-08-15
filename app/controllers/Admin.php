<?php
class Admin extends Controller
{
    // Tiền tố URL của khu vực (admin / staff) - lớp con ghi đè
    protected $base = 'admin';

    public function __construct()
    {
        if (!$this->authorize()) {
            $this->redirect('auth/login');
        }
    }

    // Quyền truy cập - lớp con ghi đè để cho phép nhân viên
    protected function authorize(): bool
    {
        return isAdmin();
    }

    protected function render(string $view, array $data = [])
    {
        $data['categories'] = $this->model('Category')->all();
        $data['base']       = $this->base;
        $this->view($view, $data);
    }

    // Dashboard
    public function index()
    {
        $productModel = $this->model('Product');
        $orderModel   = $this->model('Order');
        $userModel    = $this->model('User');
        $this->render('admin/dashboard', [
            'pageTitle'    => 'Quản trị - FOUREYSHOP',
            'totalProduct' => $productModel->count(),
            'totalOrder'   => $orderModel->count(),
            'totalUser'    => $userModel->countCustomers(),
            'revenue'      => $orderModel->revenue(),
            'recentOrders' => array_slice($orderModel->all(), 0, 8),
        ]);
    }

    // ============ SẢN PHẨM ============
    public function products()
    {
        $this->render('admin/products', [
            'pageTitle' => 'Quản lý sản phẩm',
            'products'  => $this->model('Product')->all(),
        ]);
    }

    public function form($id = null)
    {
        $productModel = $this->model('Product');
        $product = $id ? $productModel->find((int)$id) : null;
        $this->render('admin/product_form', [
            'pageTitle' => $product ? 'Sửa sản phẩm' : 'Thêm sản phẩm',
            'product'   => $product,
            'brandList' => $productModel->brands(),
        ]);
    }

    public function save()
    {
        $id = (int)($_POST['id'] ?? 0);
        $d = [
            'name'           => trim($_POST['name'] ?? ''),
            'slug'           => trim($_POST['slug'] ?? '') ?: $this->slugify($_POST['name'] ?? ''),
            'category'       => $_POST['category'] ?? '',
            'brand'          => trim($_POST['brand'] ?? ''),
            'price'          => (int)($_POST['price'] ?? 0),
            'original_price' => (int)($_POST['original_price'] ?? 0),
            'image'          => trim($_POST['image'] ?? ''),
            'stock'          => (int)($_POST['stock'] ?? 0),
            'description'    => trim($_POST['description'] ?? ''),
            'is_new'         => isset($_POST['is_new']) ? 1 : 0,
            'is_bestseller'  => isset($_POST['is_bestseller']) ? 1 : 0,
            'is_sale'        => isset($_POST['is_sale']) ? 1 : 0,
        ];
        $productModel = $this->model('Product');
        if ($id) $productModel->update($id, $d);
        else     $productModel->create($d);
        $this->redirect('admin/products');
    }

    public function delete($id = 0)
    {
        $this->model('Product')->delete((int)$id);
        $this->redirect('admin/products');
    }

    // ============ DANH MỤC ============
    public function categories()
    {
        $this->render('admin/categories', [
            'pageTitle'  => 'Quản lý danh mục',
            'categoryList' => $this->model('Category')->allWithCount(),
        ]);
    }

    public function categoryForm($id = null)
    {
        $category = $id ? $this->model('Category')->find((int)$id) : null;
        $this->render('admin/category_form', [
            'pageTitle' => $category ? 'Sửa danh mục' : 'Thêm danh mục',
            'category'  => $category,
        ]);
    }

    public function categorySave()
    {
        $id = (int)($_POST['id'] ?? 0);
        $d = [
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
        ];
        if ($d['name'] === '') $this->redirect('admin/categories');
        $model = $this->model('Category');
        if ($id) $model->update($id, $d);
        else     $model->create($d);
        $this->redirect('admin/categories');
    }

    public function categoryDelete($id = 0)
    {
        $this->model('Category')->delete((int)$id);
        $this->redirect('admin/categories');
    }

    // ============ KHÁCH HÀNG ============
    public function customers()
    {
        $this->render('admin/customers', [
            'pageTitle' => 'Quản lý khách hàng',
            'customers' => $this->model('User')->allWithStats(),
        ]);
    }

    public function customer($id = 0)
    {
        $user = $this->model('User')->find((int)$id);
        if (!$user) $this->redirect('admin/customers');
        $this->render('admin/customer_detail', [
            'pageTitle' => 'Khách hàng: ' . $user['name'],
            'customer'  => $user,
            'orders'    => $this->model('Order')->byUser((int)$id),
        ]);
    }

    public function customerStatus()
    {
        $id     = (int)($_POST['id'] ?? 0);
        $status = (int)($_POST['status'] ?? 1);
        $this->model('User')->setStatus($id, $status);
        $this->redirect('admin/customer/' . $id);
    }

    // ============ THỐNG KÊ DOANH THU ============
    public function stats()
    {
        $orderModel = $this->model('Order');
        $year = (int)($_GET['year'] ?? date('Y'));

        $this->render('admin/stats', [
            'pageTitle'        => 'Thống kê doanh thu',
            'summary'          => $orderModel->summary(),
            'byMonth'          => $orderModel->revenueByMonth($year),
            'byCategory'       => $orderModel->revenueByCategory(),
            'topProducts'      => $orderModel->topProducts(10),
            'years'            => $orderModel->years(),
            'selectedYear'     => $year,
            'totalCustomers'   => $this->model('User')->countCustomers(),
        ]);
    }

    // ============ ĐƠN HÀNG ============
    public function orders()
    {
        $this->render('admin/orders', [
            'pageTitle' => 'Quản lý đơn hàng',
            'orders'    => $this->model('Order')->all(),
        ]);
    }

    public function order($id = 0)
    {
        $order = $this->model('Order')->find((int)$id);
        if (!$order) $this->redirect('admin/orders');
        $this->render('admin/order_detail', [
            'pageTitle' => 'Đơn hàng #' . $id,
            'order'     => $order,
        ]);
    }

    public function updateStatus()
    {
        $id     = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'pending';
        $this->model('Order')->updateStatus($id, $status);
        $this->redirect('admin/order/' . $id);
    }

    // ============ CHÍNH SÁCH ============
    public function policies()
    {
        $this->render('admin/policies', [
            'pageTitle' => 'Quản lý chính sách',
            'policies'  => $this->model('Policy')->all(),
        ]);
    }

    public function policyForm($id = null)
    {
        $policy = $id ? $this->model('Policy')->find((int)$id) : null;
        $this->render('admin/policy_form', [
            'pageTitle' => $policy ? 'Sửa chính sách' : 'Thêm chính sách',
            'policy'    => $policy,
        ]);
    }

    public function policySave()
    {
        $id = (int)($_POST['id'] ?? 0);
        $d = [
            'title'       => trim($_POST['title'] ?? ''),
            'slug'        => trim($_POST['slug'] ?? '') ?: $this->slugify($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'sort_order'  => (int)($_POST['sort_order'] ?? 0),
        ];
        if ($d['title'] === '' || $d['slug'] === '') $this->redirect($this->base . '/policies');
        $model = $this->model('Policy');
        if ($id) $model->update($id, $d);
        else     $model->create($d);
        $this->redirect($this->base . '/policies');
    }

    public function policyDelete($id = 0)
    {
        $this->model('Policy')->delete((int)$id);
        $this->redirect($this->base . '/policies');
    }

    private function slugify(string $str): string
    {
        $str = mb_strtolower(trim($str), 'UTF-8');
        $map = ['à','á','ạ','ả','ã','â','ầ','ấ','ậ','ẩ','ẫ','ă','ằ','ắ','ặ','ẳ','ẵ','è','é','ẹ','ẻ','ẽ','ê','ề','ế','ệ','ể','ễ','ì','í','ị','ỉ','ĩ','ò','ó','ọ','ỏ','õ','ô','ồ','ố','ộ','ổ','ỗ','ơ','ờ','ớ','ợ','ở','ỡ','ù','ú','ụ','ủ','ũ','ư','ừ','ứ','ự','ử','ữ','ỳ','ý','ỵ','ỷ','ỹ','đ'];
        $rep = ['a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','e','e','e','e','e','e','e','e','e','e','e','i','i','i','i','i','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','u','u','u','u','u','u','u','u','u','u','u','y','y','y','y','y','d'];
        $str = str_replace($map, $rep, $str);
        $str = preg_replace('/[^a-z0-9]+/', '-', $str);
        return trim($str, '-');
    }
}
