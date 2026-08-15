<?php
class Products extends Controller
{
    // /products  (danh sách + lọc qua query string)
    public function index()
    {
        $productModel  = $this->model('Product');
        $categoryModel = $this->model('Category');

        $opts = [
            'category' => $_GET['category'] ?? '',
            'brand'    => $_GET['brand'] ?? '',
            'q'        => trim($_GET['q'] ?? ''),
            'filter'   => $_GET['filter'] ?? '',
            'sort'     => $_GET['sort'] ?? '',
        ];

        $catId = is_numeric($opts['category']) ? (int)$opts['category'] : null;
        $this->view('products/index', [
            'pageTitle'  => 'Sản phẩm - FOUREYSHOP',
            'categories' => $categoryModel->all(),
            'brands'     => $productModel->brands($catId),
            'products'   => $productModel->filter($opts),
            'opts'       => $opts,
        ]);
    }

    // /products/show/{slug}
    public function show($slug = null)
    {
        $productModel  = $this->model('Product');
        $categoryModel = $this->model('Category');

        $product = $slug ? $productModel->findBySlug($slug) : null;
        if (!$product) {
            http_response_code(404);
            $this->view('errors/404', ['pageTitle' => 'Không tìm thấy sản phẩm']);
            return;
        }

        $this->view('products/show', [
            'pageTitle'  => $product['name'] . ' - FOUREYSHOP',
            'product'    => $product,
            'related'    => $productModel->related($product, 4),
            'categories' => $categoryModel->all(),
        ]);
    }
}
