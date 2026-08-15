<?php
// Controller công khai - hiển thị danh sách & chi tiết chính sách
class Policies extends Controller
{
    public function index()
    {
        $list = $this->model('Policy')->all();
        $this->view('policies/index', [
            'pageTitle' => 'Chính sách - FOUREYSHOP',
            'policies'  => $list,
        ]);
    }

    public function show($slug = '')
    {
        $slug = trim((string)$slug);
        $policy = $slug !== '' ? $this->model('Policy')->findBySlug($slug) : null;
        if (!$policy) {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }
        $this->view('policies/show', [
            'pageTitle' => $policy['title'] . ' - FOUREYSHOP',
            'policy'    => $policy,
            'policies'  => $this->model('Policy')->all(),
        ]);
    }
}
