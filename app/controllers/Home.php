<?php
class Home extends Controller
{
    public function index()
    {
        $productModel  = $this->model('Product');
        $categoryModel = $this->model('Category');

        $this->view('home/index', [
            'pageTitle'   => 'FOUREYSHOP - PC Gaming & Linh kiện máy tính',
            'categories'  => $categoryModel->all(),
            'featured'    => $productModel->featured(8),
            'newProducts' => $productModel->byFlag('new', 8),
            'bestSellers' => $productModel->byFlag('bestseller', 8),
            'saleProducts'=> $productModel->byFlag('sale', 8),
        ]);
    }
}
