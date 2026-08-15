<?php
// Khu vực dành cho Nhân viên: dùng lại toàn bộ chức năng của Admin
// nhưng KHÔNG có phần quản lý khách hàng.
require_once __DIR__ . '/Admin.php';

class Staff extends Admin
{
    protected $base = 'staff';

    // Cho phép cả nhân viên và quản trị viên truy cập
    protected function authorize(): bool
    {
        return isStaffOrAdmin();
    }

    // Chặn các chức năng quản lý khách hàng đối với nhân viên
    public function customers()
    {
        $this->redirect('staff');
    }

    public function customer($id = 0)
    {
        $this->redirect('staff');
    }

    public function customerStatus()
    {
        $this->redirect('staff');
    }
}
