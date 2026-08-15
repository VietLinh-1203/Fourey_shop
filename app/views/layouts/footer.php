</main>
<footer class="footer">
    <div class="container footer-grid">
        <div>
            <div class="logo"><span class="logo-mark">F</span><span class="logo-text">FOUREY<span class="accent">SHOP</span></span></div>
            <p class="footer-desc">Cửa hàng PC Gaming & linh kiện máy tính chính hãng, giá tốt, bảo hành uy tín.</p>
            <p>📍 123 Đường Công Nghệ, Hà Đông, Hà Nội</p>
            <p>📞 1800 1234</p>
            <p>✉ support@foureyshop.vn</p>
        </div>
        <div>
            <h4>Danh mục</h4>
            <a href="<?= url('products?category=pc-gaming') ?>">PC Gaming</a>
            <a href="<?= url('products?category=laptop') ?>">Laptop</a>
            <a href="<?= url('products?category=vga') ?>">Card đồ họa</a>
            <a href="<?= url('products?category=cpu') ?>">CPU</a>
            <a href="<?= url('pcbuilder') ?>">Xây dựng cấu hình</a>
        </div>
        <div>
            <h4>Chính sách</h4>
            <a href="<?= url('policies/show/bao-mat') ?>">Chính Sách Bảo Mật</a>
            <a href="<?= url('policies/show/bao-hanh') ?>">Quy Định Bảo Hành</a>
            <a href="<?= url('policies/show/doi-tra') ?>">Chính Sách Đổi Trả</a>
            <a href="<?= url('policies/show/dieu-khoan') ?>">Điều khoản sử dụng</a>
            <a href="<?= url('policies/show/van-chuyen') ?>">Chính sách vận chuyển &amp; kiểm hàng</a>
            <a href="<?= url('policies') ?>" style="opacity:.75">Xem tất cả &rarr;</a>
        </div>
        <div>
            <h4>Tài khoản</h4>
            <a href="<?= url('auth/login') ?>">Đăng nhập</a>
            <a href="<?= url('auth/register') ?>">Đăng ký</a>
            <a href="<?= url('account') ?>">Đơn hàng của tôi</a>
            <a href="<?= url('cart') ?>">Giỏ hàng</a>
        </div>
    </div>
    <div class="footer-bottom">© <?= date('Y') ?> FOUREYSHOP. Đồ án website thương mại điện tử.</div>
</footer>
<script>
  window.BASE_URL = '<?= BASE_URL ?>';
  window.CART_ADD_URL = '<?= url('cart/add') ?>';
  window.CART_UPDATE_URL = '<?= url('cart/update') ?>';
</script>
<script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
