<?php /** @var array $order */ ?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title><?= e($pageTitle ?? 'Báo giá') ?></title>
<style>
  *{box-sizing:border-box}
  body{font-family:'Segoe UI',Arial,sans-serif;color:#111;margin:0;background:#f3f4f6}
  .sheet{background:#fff;max-width:820px;margin:24px auto;padding:36px;box-shadow:0 2px 12px rgba(0,0,0,.08)}
  .row{display:flex;justify-content:space-between;align-items:flex-start;gap:24px}
  .brand{font-size:28px;font-weight:800;color:#ff6b00;letter-spacing:1px}
  .muted{color:#6b7280;font-size:13px}
  h1{font-size:22px;margin:24px 0 4px;text-transform:uppercase;text-align:center;letter-spacing:2px}
  .meta{margin:16px 0;font-size:14px}
  .meta div{margin:3px 0}
  table{width:100%;border-collapse:collapse;margin-top:14px;font-size:14px}
  th,td{border:1px solid #d1d5db;padding:8px 10px;text-align:left}
  th{background:#f9fafb}
  td.right,th.right{text-align:right}
  td.center,th.center{text-align:center}
  tfoot td{font-weight:700;background:#fafafa}
  .total{color:#ff6b00;font-size:16px}
  .sign{display:flex;justify-content:space-between;margin-top:48px;font-size:14px;text-align:center}
  .sign div{width:45%}
  .sign small{display:block;color:#6b7280;font-weight:400;font-style:italic}
  .actions{max-width:820px;margin:0 auto 24px;text-align:right}
  .btn{display:inline-block;padding:8px 16px;background:#111;color:#fff;text-decoration:none;border-radius:6px;font-size:14px;border:0;cursor:pointer}
  .btn.outline{background:#fff;color:#111;border:1px solid #d1d5db;margin-right:8px}
  @media print{
    body{background:#fff}
    .actions{display:none}
    .sheet{box-shadow:none;margin:0;max-width:100%}
  }
</style>
</head>
<body>
<div class="actions">
  <a href="javascript:history.back()" class="btn outline">← Quay lại</a>
  <button class="btn" onclick="window.print()">🖨 In phiếu</button>
</div>
<div class="sheet">
  <div class="row">
    <div>
      <div class="brand">FOUREYSHOP</div>
      <div class="muted">Cửa hàng PC Gaming &amp; linh kiện chính hãng</div>
      <div class="muted">Hotline: 1800 1234 — Email: support@foureyshop.vn</div>
    </div>
    <div style="text-align:right" class="muted">
      Số: <strong>BG-<?= str_pad((int)$order['id'], 6, '0', STR_PAD_LEFT) ?></strong><br>
      Ngày: <?= date('d/m/Y', strtotime($order['created_at'])) ?>
    </div>
  </div>

  <h1>Báo giá sản phẩm</h1>

  <div class="meta">
    <div><strong>Khách hàng:</strong> <?= e($order['customer_name'] ?? '') ?></div>
    <div><strong>Điện thoại:</strong> <?= e($order['customer_phone'] ?? '') ?></div>
    <?php if (!empty($order['customer_email'])): ?>
      <div><strong>Email:</strong> <?= e($order['customer_email']) ?></div>
    <?php endif; ?>
    <div><strong>Địa chỉ:</strong> <?= e($order['address'] ?? '') ?></div>
  </div>

  <table>
    <thead>
      <tr>
        <th class="center" style="width:40px">#</th>
        <th>Sản phẩm</th>
        <th class="center" style="width:60px">SL</th>
        <th class="right" style="width:130px">Đơn giá</th>
        <th class="right" style="width:140px">Thành tiền</th>
      </tr>
    </thead>
    <tbody>
    <?php $i=1; foreach ($order['items'] as $it): $line = (int)$it['price'] * (int)$it['quantity']; ?>
      <tr>
        <td class="center"><?= $i++ ?></td>
        <td><?= e($it['product_name']) ?></td>
        <td class="center"><?= (int)$it['quantity'] ?></td>
        <td class="right"><?= formatPrice($it['price']) ?></td>
        <td class="right"><?= formatPrice($line) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="4" class="right">Tổng cộng</td>
        <td class="right total"><?= formatPrice($order['total']) ?></td>
      </tr>
    </tfoot>
  </table>

  <p class="muted" style="margin-top:14px">
    * Báo giá có hiệu lực 7 ngày kể từ ngày phát hành. Giá đã bao gồm VAT.
    Phí vận chuyển báo riêng tuỳ khu vực.
  </p>

  <div class="sign">
    <div>
      <strong>KHÁCH HÀNG</strong>
      <small>(Ký, ghi rõ họ tên)</small>
    </div>
    <div>
      <strong>FOUREYSHOP</strong>
      <small>(Ký, đóng dấu)</small>
    </div>
  </div>
</div>
</body>
</html>
