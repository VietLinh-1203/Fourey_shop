<?php
class Account extends Controller
{
    public function index()
    {
        $user = currentUser();
        if (!$user) $this->redirect('auth/login');

        $userModel     = $this->model('User');
        $orderModel    = $this->model('Order');
        $categoryModel = $this->model('Category');

        // Lấy thông tin đầy đủ (có địa chỉ) từ DB
        $fullUser = $userModel->find((int)$user['id']) ?: $user;

        $this->view('account/index', [
            'pageTitle'  => 'Tài khoản - FOUREYSHOP',
            'user'       => $fullUser,
            'orders'     => $orderModel->byUser((int)$user['id']),
            'categories' => $categoryModel->all(),
            'success'    => $_SESSION['account_success'] ?? null,
        ]);
        unset($_SESSION['account_success']);
    }

    // Trang sửa thông tin cá nhân
    public function edit()
    {
        $user = currentUser();
        if (!$user) $this->redirect('auth/login');

        $userModel     = $this->model('User');
        $categoryModel = $this->model('Category');
        $fullUser = $userModel->find((int)$user['id']) ?: $user;

        $this->view('account/edit', [
            'pageTitle'  => 'Sửa thông tin - FOUREYSHOP',
            'user'       => $fullUser,
            'categories' => $categoryModel->all(),
            'errors'     => $_SESSION['profile_errors'] ?? [],
            'old'        => $_SESSION['profile_old'] ?? [],
        ]);
        unset($_SESSION['profile_errors'], $_SESSION['profile_old']);
    }

    // POST: cập nhật thông tin cá nhân
    public function update()
    {
        $user = currentUser();
        if (!$user) $this->redirect('auth/login');

        $data = [
            'name'    => trim($_POST['name'] ?? ''),
            'phone'   => trim($_POST['phone'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
        ];

        $errors = [];
        if ($data['name'] === '') $errors['name'] = 'Vui lòng nhập họ tên';
        if ($data['phone'] !== '' && !preg_match('/^[0-9]{9,11}$/', $data['phone'])) {
            $errors['phone'] = 'Số điện thoại không hợp lệ';
        }

        if ($errors) {
            $_SESSION['profile_errors'] = $errors;
            $_SESSION['profile_old']    = $data;
            $this->redirect('account/edit');
        }

        $userModel = $this->model('User');
        $userModel->updateProfile((int)$user['id'], $data);

        // Cập nhật lại session để hiển thị ngay
        $_SESSION['user']['name']    = $data['name'];
        $_SESSION['user']['phone']   = $data['phone'];
        $_SESSION['user']['address'] = $data['address'];

        $_SESSION['account_success'] = 'Đã cập nhật thông tin cá nhân';
        $this->redirect('account');
    }
}
