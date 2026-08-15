# FOUREYSHOP — Website thương mại điện tử (PHP MVC + MySQL)

Cửa hàng PC Gaming & linh kiện máy tính. Frontend HTML/CSS/JS thuần, backend PHP theo mô hình MVC, CSDL MySQL — chạy trên XAMPP.

## 1. Yêu cầu
- XAMPP (Apache + PHP 7.4+ và MySQL/MariaDB)

## 2. Cài đặt

1. **Chép mã nguồn**: Copy toàn bộ thư mục `foureyshop` vào `C:\xampp\htdocs\`
   → Đường dẫn cuối cùng: `C:\xampp\htdocs\foureyshop`

2. **Bật dịch vụ**: Mở XAMPP Control Panel → Start **Apache** và **MySQL**.

3. **Tạo CSDL**:
   - Mở http://localhost/phpmyadmin
   - Tab **Import** → chọn file `database/schema.sql` → **Go**
   - (File này tự tạo database `foureyshop`, các bảng và dữ liệu mẫu)

4. **Kiểm tra cấu hình** trong `config/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'foureyshop');
   define('DB_USER', 'root');
   define('DB_PASS', '');            // XAMPP mặc định để trống
   define('BASE_URL', '/foureyshop'); // đổi nếu đặt thư mục tên khác
   ```

5. **Truy cập**: http://localhost/foureyshop

## 3. Tài khoản quản trị mẫu
- Email: `admin@foureyshop.vn`
- Mật khẩu: `admin123`
- Trang quản trị: http://localhost/foureyshop/admin

## 4. Cấu trúc thư mục (MVC)
```
foureyshop/
├── index.php              # Front controller (điểm vào duy nhất)
├── .htaccess              # Rewrite URL về index.php
├── config/config.php      # Cấu hình CSDL & BASE_URL
├── database/schema.sql    # Schema + dữ liệu mẫu
├── app/
│   ├── core/              # App (router), Controller, Database (PDO)
│   ├── controllers/       # Home, Products, Cart, Checkout, Auth, Account, Pcbuilder, Admin
│   ├── models/            # Product, Category, User, Order
│   ├── views/             # Giao diện (layouts, home, products, cart, ...)
│   └── helpers/           # Hàm tiện ích dùng chung
└── public/
    ├── css/style.css      # Toàn bộ CSS
    └── js/main.js         # JavaScript (giỏ hàng AJAX, gallery, PC builder)
```

## 5. Tính năng
- Trang chủ: hero, danh mục, sản phẩm nổi bật / mới / bán chạy / khuyến mãi
- Danh sách sản phẩm: lọc theo danh mục, thương hiệu, tìm kiếm, sắp xếp
- Chi tiết sản phẩm: gallery ảnh, thông số kỹ thuật, sản phẩm liên quan
- Giỏ hàng (session) + thêm vào giỏ bằng AJAX
- Đặt hàng (COD / chuyển khoản / MoMo) → lưu vào CSDL
- Đăng ký / đăng nhập / đăng xuất (mật khẩu mã hoá bcrypt)
- Trang tài khoản + lịch sử đơn hàng
- Công cụ Build PC (ước tính chi phí cấu hình)
- Trang quản trị: thống kê, CRUD sản phẩm, quản lý & cập nhật trạng thái đơn hàng

## 6. Lưu ý
- Nếu trang con báo lỗi 404 (Object not found), kiểm tra Apache đã bật `mod_rewrite`
  (mặc định XAMPP đã bật) và file `.htaccess` còn nguyên.
- Nếu đặt thư mục tên khác `foureyshop`, nhớ sửa `BASE_URL` trong `config/config.php`.
