<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    .header { display:flex; justify-content:space-between; align-items:flex-start; }
    .title { font-size: 18px; font-weight: bold; margin: 0; }
    .muted { color:#666; }
    hr { border:0; border-top:1px solid #ddd; margin: 12px 0; }
    table { width:100%; border-collapse:collapse; }
    th, td { border:1px solid #ddd; padding:8px; }
    th { background:#f3f3f3; text-align:left; }
    .right { text-align:right; }
    .totals td { border:none; padding:4px 0; }
    .totals .label { color:#666; }
    .big { font-size: 16px; font-weight:bold; }
  </style>
</head>
<body>

  <div class="header">
    <div>
      <p class="title"><?= htmlspecialchars($settings['company_name'] ?? 'Mobile Store POS') ?></p>
      <div class="muted">Receipt / Invoice</div>
    </div>
    <div class="right">
      <div><strong>Sale #:</strong> <?= (int)$sale['id'] ?></div>
      <div><strong>Date:</strong> <?= htmlspecialchars($sale['created_at']) ?></div>
      <div><strong>Cashier:</strong> <?= htmlspecialchars($sale['cashier'] ?? '-') ?></div>
    </div>
  </div>

  <hr>

  <table>
    <thead>
      <tr>
        <th>Product</th>
        <th>SKU</th>
        <th class="right">Qty</th>
        <th class="right">Unit</th>
        <th class="right">Line Total</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?= htmlspecialchars($it['product_name'] ?? '-') ?></td>
          <td><?= htmlspecialchars($it['product_sku'] ?? '-') ?></td>
          <td class="right"><?= (int)$it['qty'] ?></td>
          <td class="right"><?= htmlspecialchars($settings['currency'] ?? 'USD') ?> <?= number_format((float)$it['unit_price'], 2) ?></td>
          <td class="right"><?= htmlspecialchars($settings['currency'] ?? 'USD') ?> <?= number_format((float)$it['line_total'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <hr>

  <table class="totals" style="width:100%;">
    <tr>
      <td class="label">Payment Method</td>
      <td class="right"><strong><?= htmlspecialchars($sale['payment_method']) ?></strong></td>
    </tr>
    <tr>
      <td class="label">Status</td>
      <td class="right"><strong><?= htmlspecialchars($sale['status']) ?></strong></td>
    </tr>
    <tr>
      <td class="label big">TOTAL</td>
      <td class="right big"><?= htmlspecialchars($settings['currency'] ?? 'USD') ?> <?= number_format((float)$sale['total'], 2) ?></td>
    </tr>
  </table>

  <?php if (!empty($settings['receipt_footer'])): ?>
    <hr>
    <div class="muted"><?= htmlspecialchars($settings['receipt_footer']) ?></div>
  <?php endif; ?>

</body>
</html>
