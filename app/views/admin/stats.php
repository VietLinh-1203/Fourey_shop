<div class="container">
    <div class="page-head" style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap">
        <div><h1>📊 Thống kê doanh thu</h1><p>Phân tích hiệu suất kinh doanh của FOUREYSHOP.</p></div>
        <form method="get" action="<?= url($base . '/stats') ?>" style="display:flex;align-items:center;gap:8px">
            <label style="font-size:14px;color:#6b7280">Năm:</label>
            <select name="year" onchange="this.form.submit()" class="pcpp-select" style="min-width:120px">
                <?php foreach ($years as $y): ?>
                    <option value="<?= (int)$y ?>" <?= (int)$y === (int)$selectedYear ? 'selected' : '' ?>><?= (int)$y ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>
    <?php $adminActive='stats'; include __DIR__.'/../partials/admin_tabs.php'; ?>

    <!-- Tổng kết -->
    <div class="stat-grid">
        <div class="stat"><div class="label">Tổng doanh thu</div><div class="val orange"><?= formatPrice($summary['revenue']) ?></div></div>
        <div class="stat"><div class="label">Tổng đơn hàng</div><div class="val"><?= (int)$summary['total_orders'] ?></div></div>
        <div class="stat"><div class="label">Giá trị TB / đơn</div><div class="val"><?= formatPrice($summary['avg_order_value']) ?></div></div>
        <div class="stat"><div class="label">Khách hàng</div><div class="val"><?= (int)$totalCustomers ?></div></div>
    </div>

    <div class="stat-grid" style="margin-top:0">
        <div class="stat"><div class="label">Đơn hoàn thành</div><div class="val" style="color:#16a34a"><?= (int)$summary['completed_orders'] ?></div></div>
        <div class="stat"><div class="label">Đơn chờ xử lý</div><div class="val" style="color:#d97706"><?= (int)$summary['pending_orders'] ?></div></div>
        <div class="stat"><div class="label">Đơn đã huỷ</div><div class="val" style="color:#dc2626"><?= (int)$summary['cancelled_orders'] ?></div></div>
        <div class="stat">
            <div class="label">Tỷ lệ hoàn thành</div>
            <div class="val"><?= (int)$summary['total_orders'] > 0 ? round((int)$summary['completed_orders'] / (int)$summary['total_orders'] * 100) : 0 ?>%</div>
        </div>
    </div>

    <!-- Doanh thu theo tháng -->
    <div class="card">
        <h2>Doanh thu theo tháng (<?= (int)$selectedYear ?>)</h2>
        <canvas id="chartMonth" height="110"></canvas>
    </div>

    <div class="admin-two-col">
        <!-- Doanh thu theo danh mục -->
        <div class="card">
            <h2>Doanh thu theo danh mục</h2>
            <?php if (empty($byCategory)): ?>
                <p style="color:#6b7280;font-size:14px">Chưa có dữ liệu.</p>
            <?php else: ?>
                <canvas id="chartCat" height="220"></canvas>
            <?php endif; ?>
        </div>

        <!-- Top sản phẩm -->
        <div class="card">
            <h2>Sản phẩm bán chạy</h2>
            <?php if (empty($topProducts)): ?>
                <p style="color:#6b7280;font-size:14px">Chưa có dữ liệu.</p>
            <?php else: ?>
                <div class="table-wrap">
                    <table class="data">
                        <thead><tr><th>#</th><th>Sản phẩm</th><th>SL bán</th><th>Doanh thu</th></tr></thead>
                        <tbody>
                        <?php foreach ($topProducts as $i => $p): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td style="white-space:normal;max-width:240px"><?= e($p['name']) ?></td>
                                <td><?= (int)$p['quantity'] ?></td>
                                <td><?= formatPrice($p['revenue']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bảng doanh thu theo danh mục -->
    <?php if (!empty($byCategory)): ?>
    <div class="card">
        <h2>Chi tiết doanh thu theo danh mục</h2>
        <div class="table-wrap">
            <table class="data">
                <thead><tr><th>Danh mục</th><th>SL bán</th><th>Doanh thu</th><th>Tỷ trọng</th></tr></thead>
                <tbody>
                <?php $catTotal = array_sum(array_column($byCategory, 'revenue')); ?>
                <?php foreach ($byCategory as $c): ?>
                    <tr>
                        <td><strong><?= e($c['category']) ?></strong></td>
                        <td><?= (int)$c['quantity'] ?></td>
                        <td><?= formatPrice($c['revenue']) ?></td>
                        <td><?= $catTotal > 0 ? round($c['revenue'] / $catTotal * 100, 1) : 0 ?>%</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr style="font-weight:700"><td>Tổng</td><td></td><td><?= formatPrice($catTotal) ?></td><td>100%</td></tr>
                </tfoot>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
  const fmt = (n) => n.toLocaleString('vi-VN') + 'đ';
  const orange = '#f97316';

  // Doanh thu theo tháng
  const monthData = <?= json_encode(array_column($byMonth, 'revenue')) ?>;
  const monthLabels = <?= json_encode(array_column($byMonth, 'label')) ?>;
  const ctxM = document.getElementById('chartMonth');
  if (ctxM && window.Chart) {
    new Chart(ctxM, {
      type: 'bar',
      data: { labels: monthLabels, datasets: [{ label: 'Doanh thu', data: monthData, backgroundColor: orange, borderRadius: 6 }] },
      options: {
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => fmt(c.raw) } } },
        scales: { y: { ticks: { callback: (v) => (v / 1e6) + 'tr' } } }
      }
    });
  }

  // Doanh thu theo danh mục
  const catLabels = <?= json_encode(array_column($byCategory, 'category')) ?>;
  const catData = <?= json_encode(array_map('intval', array_column($byCategory, 'revenue'))) ?>;
  const ctxC = document.getElementById('chartCat');
  if (ctxC && window.Chart && catData.length) {
    const palette = ['#f97316','#3b82f6','#10b981','#8b5cf6','#ef4444','#eab308','#06b6d4','#ec4899','#84cc16','#6366f1','#f43f5e','#14b8a6','#a855f7','#0ea5e9','#22c55e'];
    new Chart(ctxC, {
      type: 'doughnut',
      data: { labels: catLabels, datasets: [{ data: catData, backgroundColor: palette }] },
      options: { plugins: { legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } }, tooltip: { callbacks: { label: (c) => c.label + ': ' + fmt(c.raw) } } } }
    });
  }
})();
</script>
