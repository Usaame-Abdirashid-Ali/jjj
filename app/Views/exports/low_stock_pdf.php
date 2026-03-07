<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    .title { font-size: 18px; font-weight: bold; margin-bottom: 6px; }
    .muted { color: #666; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ddd; padding: 8px; }
    th { background: #f3f3f3; text-align: left; }
    .right { text-align: right; }
  </style>
</head>
<body>
  <div class="title"><?= htmlspecialchars($settings['company_name'] ?? 'Mobile Store POS') ?> — Low Stock Report</div>
  <div class="muted">Threshold: <?= (int)$threshold ?> • Generated: <?= date('Y-m-d H:i:s') ?></div>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>SKU</th>
        <th>Category</th>
        <th class="right">Stock</th>
        <th class="right">Price</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($rows)): ?>
        <tr><td colspan="6" class="muted">No low stock items.</td></tr>
      <?php else: ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= (int)$r['id'] ?></td>
            <td><?= htmlspecialchars($r['name']) ?></td>
            <td><?= htmlspecialchars($r['sku']) ?></td>
            <td><?= htmlspecialchars($r['category_name'] ?? '-') ?></td>
            <td class="right"><?= (int)$r['stock_qty'] ?></td>
            <td class="right"><?= htmlspecialchars($settings['currency'] ?? 'USD') ?> <?= number_format((float)$r['price'], 2) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>
