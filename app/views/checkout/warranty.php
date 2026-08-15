<?php /** @var array $order */ ?>
<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<title><?= e($pageTitle ?? 'Phiếu bảo hành') ?></title>
<style>
  *{box-sizing:border-box}
  body{font-family:'Segoe UI',Arial,sans-serif;color:#111;margin:0;background:#f3f4f6}
  .sheet{background:#fff;max-width:820px;margin:24px auto;padding:36px;box-shadow:0 2px 12px rgba(0,0,0,.08);border:2px solid #ff6b00}
  .row{display:flex;justify-content:space-between;align-items:flex-start;gap:24px}
  .brand{font-size:28px;font-weight:800;color:#ff6b00;letter-spacing:1px}
  .muted{color:#6b7280;font-size:13px}
  h1{font-size:24px;margin:18px 0 4px;text-transform:uppercase;text-align:center;letter-spacing:3px;color:#ff6b00}
  .sub{text-align:center;color:#6b7280;font-size:13px;margin-bottom:18px}
  .meta{margin:16px 0;font-size:14px;display:grid;grid-template-columns:1fr 1fr;gap:6px 24px}
  .meta div strong{display:inline-block;min-width:110px;color:#374151}
  table{width:100%;border-collapse:collapse;margin-top:14px;font-size:14px}
  th,td{border:1px solid #d1d5db;padding:8px 10px;text-align:left}
  th{background:#f9fafb}
  td.center,th.center{text-align:center}
  .terms{margin-top:20px;font-size:13px;line-height:1.6}
  .terms h3{font-size:14px;margin:14px 0 6px;color:#111;text-transform:uppercase}
  .terms ol{padding-left:18px;margin:0}
  .sign{display:flex;justify-content:space-between;margin-top:36px;font-size:14px;text-align:center}
  .sign div{width:45%}
  .sign small{display:block;color:#6b7280;font-weight:400;font-style:italic}
  .stamp{position:absolute;color:#ff6b00;opacity:.18;font-size:80px;font-weight:900;transform:rotate(-18deg);pointer-events:none;left:50%;top:55%;letter-spacing:8px}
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
<div class="sheet" style="position:relative;overflow:hidden">
  <div class="row">
    <div>
      <div class="brand">FOUREYSHOP</div>
      <div class="muted">Trung tâm bảo hành chính hãng</div>
      <div class="muted">Hotline: 1800 1234 — Email: warranty@foureyshop.vn</div>
    </div>
    <div style="text-align:right" class="muted">
      Số phiếu: <strong>BH-<?= str_pad((int)$order['id'], 6, '0', STR_PAD_LEFT) ?></strong><br>
      Ngày phát hành: <?= date('d/m/Y', strtotime($order['created_at'])) ?>
    </div>
  </div>

  <h1>Phiếu bảo hành sản phẩm</h1>
  <div class="sub">Warranty Card — Giữ phiếu này để được hỗ trợ bảo hành</div>

  <div class="meta">
    <div><strong>Khách hàng:</strong> <?= e($order['customer_name'] ?? '') ?></div>
    <div><strong>Điện thoại:</strong> <?= e($order['customer_phone'] ?? '') ?></div>
    <div><strong>Mã đơn hàng:</strong> #<?= (int)$order['id'] ?></div>
    <div><strong>Ngày mua:</strong> <?= date('d/m/Y', strtotime($order['created_at'])) ?></div>
    <div style="grid-column:span 2"><strong>Địa chỉ:</strong> <?= e($order['address'] ?? '') ?></div>
  </div>

  <table>
    <thead>
      <tr>
        <th class="center" style="width:40px">#</th>
        <th>Sản phẩm được bảo hành</th>
        <th class="center" style="width:60px">SL</th>
        <th class="center" style="width:130px">Thời hạn BH</th>
      </tr>
    </thead>
    <tbody>
    <?php $i=1; foreach ($order['items'] as $it): ?>
      <tr>
        <td class="center"><?= $i++ ?></td>
        <td><?= e($it['product_name']) ?></td>
        <td class="center"><?= (int)$it['quantity'] ?></td>
        <td class="center">12 tháng</td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>

  <div class="terms">
    <h3>Điều kiện bảo hành</h3>
    <ol>
      <li>Bảo hành áp dụng cho sản phẩm còn nguyên tem, không bị cong/nứt/vỡ, không vào nước hay cháy nổ do tác động bên ngoài.</li>
      <li>Khách hàng cần mang theo phiếu bảo hành này (hoặc xuất trình bản điện tử) cùng sản phẩm khi đến trung tâm.</li>
      <li>Thời gian xử lý: 3–14 ngày làm việc tuỳ linh kiện và tình trạng cụ thể.</li>
      <li>Mọi thắc mắc liên hệ tổng đài <strong>1800 1234</strong> (miễn phí) trong giờ hành chính.</li>
    </ol>
  </div>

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
  <div class="stamp">FOUREYSHOP</div>
</div>
</body>
</html>
