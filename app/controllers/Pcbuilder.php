<?php
class Pcbuilder extends Controller
{
    // Mỗi linh kiện gắn với mã danh mục (MaDM) trong CSDL + công suất ước tính (W)
    private $parts = [
        ['key' => 'cpu',       'cat' => 3,  'label' => 'CPU - Bộ vi xử lý',   'icon' => '🧠', 'watt' => 125, 'required' => true],
        ['key' => 'mainboard', 'cat' => 4,  'label' => 'Mainboard - Bo mạch chủ', 'icon' => '🔲', 'watt' => 50,  'required' => true],
        ['key' => 'vga',       'cat' => 5,  'label' => 'VGA - Card đồ họa',   'icon' => '🎮', 'watt' => 320, 'required' => false],
        ['key' => 'ram',       'cat' => 6,  'label' => 'RAM - Bộ nhớ',        'icon' => '💾', 'watt' => 10,  'required' => true],
        ['key' => 'ssd',       'cat' => 7,  'label' => 'SSD - Ổ cứng',        'icon' => '⚡', 'watt' => 10,  'required' => true],
        ['key' => 'hdd',       'cat' => 8,  'label' => 'HDD - Ổ lưu trữ',     'icon' => '🗄️', 'watt' => 10,  'required' => false],
        ['key' => 'psu',       'cat' => 9,  'label' => 'Nguồn - PSU',         'icon' => '🔌', 'watt' => 0,   'required' => true],
        ['key' => 'case',      'cat' => 10, 'label' => 'Case - Vỏ máy',       'icon' => '🖥️', 'watt' => 0,   'required' => true],
        ['key' => 'monitor',   'cat' => 11, 'label' => 'Màn hình',            'icon' => '🖼️', 'watt' => 0,   'required' => false],
        ['key' => 'keyboard',  'cat' => 12, 'label' => 'Bàn phím',            'icon' => '⌨️', 'watt' => 0,   'required' => false],
        ['key' => 'mouse',     'cat' => 13, 'label' => 'Chuột',               'icon' => '🖱️', 'watt' => 0,   'required' => false],
        ['key' => 'cooler',    'cat' => 15, 'label' => 'Tản nhiệt / Phụ kiện','icon' => '❄️', 'watt' => 15,  'required' => false],
    ];

    public function index()
    {
        $productModel  = $this->model('Product');
        $categoryModel = $this->model('Category');

        $options = [];
        foreach ($this->parts as $part) {
            $options[$part['key']] = $productModel->filter([
                'category' => $part['cat'],
                'sort'     => 'price-asc',
            ]);
        }

        $this->view('pcbuilder/index', [
            'pageTitle'  => 'Xây dựng cấu hình PC - FOUREYSHOP',
            'parts'      => $this->parts,
            'options'    => $options,
            'categories' => $categoryModel->all(),
        ]);
    }
}
