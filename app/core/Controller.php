<?php
// Controller cơ sở: nạp model và render view
class Controller
{
    // Nạp model
    protected function model(string $name)
    {
        $file = __DIR__ . '/../models/' . $name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return new $name();
        }
        die('Không tìm thấy model: ' . $name);
    }

    // Render view với layout header/footer
    protected function view(string $name, array $data = [], bool $withLayout = true): void
    {
        extract($data);
        $file = __DIR__ . '/../views/' . $name . '.php';
        if (!file_exists($file)) {
            die('Không tìm thấy view: ' . $name);
        }
        if ($withLayout) {
            require __DIR__ . '/../views/layouts/header.php';
            require $file;
            require __DIR__ . '/../views/layouts/footer.php';
        } else {
            require $file;
        }
    }

    // Trả JSON (dùng cho AJAX giỏ hàng)
    protected function json($data): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
        exit;
    }
}
