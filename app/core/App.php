<?php
// Bộ định tuyến đơn giản: /controller/action/param1/param2...
class App
{
    protected $controller = DEFAULT_CONTROLLER;
    protected $action     = DEFAULT_ACTION;
    protected $params     = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        // Controller
        if (isset($url[0]) && $url[0] !== '') {
            $candidate = ucfirst(strtolower($url[0]));
            $file = __DIR__ . '/../controllers/' . $candidate . '.php';
            if (file_exists($file)) {
                $this->controller = $candidate;
                unset($url[0]);
            } else {
                $this->notFound();
            }
        }

        require_once __DIR__ . '/../controllers/' . $this->controller . '.php';
        $controllerObj = new $this->controller;

        // Action
        if (isset($url[1])) {
            if (method_exists($controllerObj, $url[1])) {
                $this->action = $url[1];
            } else {
                $this->notFound();
            }
            unset($url[1]);
        }

        // Params còn lại
        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$controllerObj, $this->action], $this->params);
    }

    private function parseUrl(): array
    {
        if (!empty($_GET['url'])) {
            return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
        }
        return [];
    }

    private function notFound(): void
    {
        http_response_code(404);
        require_once __DIR__ . '/Controller.php';
        $c = new Controller();
        $c->view('errors/404');
        exit;
    }
}
