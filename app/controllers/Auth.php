<?php
class Auth extends Controller
{
    public function login()
    {
        if (currentUser()) $this->redirect('account');
        $categoryModel = $this->model('Category');
        $this->view('auth/login', [
            'pageTitle'  => 'Đăng nhập - FOUREYSHOP',
            'categories' => $categoryModel->all(),
            'error'      => $_SESSION['auth_error'] ?? null,
            'old'        => $_SESSION['auth_old'] ?? [],
        ]);
        unset($_SESSION['auth_error'], $_SESSION['auth_old']);
    }

    public function doLogin()
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $userModel = $this->model('User');
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $_SESSION['auth_error'] = 'Email hoặc mật khẩu không đúng';
            $_SESSION['auth_old']   = ['email' => $email];
            $this->redirect('auth/login');
        }

        unset($user['password']);
        $_SESSION['user'] = $user;
        if ($user['role'] === 'admin')      $this->redirect('admin');
        elseif ($user['role'] === 'staff')  $this->redirect('staff');
        else                                $this->redirect('account');
    }

    public function register()
    {
        if (currentUser()) $this->redirect('account');
        $categoryModel = $this->model('Category');
        $this->view('auth/register', [
            'pageTitle'  => 'Đăng ký - FOUREYSHOP',
            'categories' => $categoryModel->all(),
            'errors'     => $_SESSION['reg_errors'] ?? [],
            'old'        => $_SESSION['reg_old'] ?? [],
        ]);
        unset($_SESSION['reg_errors'], $_SESSION['reg_old']);
    }

    public function doRegister()
    {
        $data = [
            'name'     => trim($_POST['name'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'phone'    => trim($_POST['phone'] ?? ''),
            'password' => $_POST['password'] ?? '',
        ];
        $confirm = $_POST['confirm'] ?? '';

        $userModel = $this->model('User');
        $errors = [];
        if ($data['name'] === '') $errors['name'] = 'Vui lòng nhập họ tên';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Email không hợp lệ';
        elseif ($userModel->findByEmail($data['email'])) $errors['email'] = 'Email đã được sử dụng';
        if (strlen($data['password']) < 6) $errors['password'] = 'Mật khẩu tối thiểu 6 ký tự';
        if ($data['password'] !== $confirm) $errors['confirm'] = 'Mật khẩu nhập lại không khớp';

        if ($errors) {
            $_SESSION['reg_errors'] = $errors;
            $_SESSION['reg_old']    = $data;
            $this->redirect('auth/register');
        }

        $id = $userModel->create($data);
        $_SESSION['user'] = [
            'id' => $id, 'name' => $data['name'], 'email' => $data['email'],
            'phone' => $data['phone'], 'role' => 'customer',
        ];
        $this->redirect('account');
    }

    public function logout()
    {
        unset($_SESSION['user']);
        $this->redirect('');
    }
}
