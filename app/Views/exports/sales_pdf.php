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
    .kpi { margin-top: 8px; }
  </style>
</head>
<body>
  <div class="title"><?= htmlspecialchars($settings['company_name'] ?? 'Mobile Store POS') ?> — Sales Report</div>
  <div class="muted">Range: <?= htmlspecialchars($from) ?> to <?= htmlspecialchars($to) ?> • Generated: <?= date('Y-m-d H:i:s') ?></div>

  <div class="kpi">
    <strong>Total Orders:</strong> <?= (int)$orders ?> &nbsp;&nbsp;
    <strong>Total Revenue:</strong> <?= htmlspecialchars($settings['currency'] ?? 'USD') ?> <?= number_format((float)$revenue, 2) ?>
  </div>

  <table>
    <thead>
      <tr>
        <th>Sale #</th>
        <th>Cashier</th>
        <th class="right">Total</th>
        <th>Payment</th>
        <th>Status</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($rows)): ?>
        <tr><td colspan="6" class="muted">No sales found.</td></tr>
      <?php else: ?>
        <?php foreach ($rows as $s): ?>
          <tr>
            <td>#<?= (int)$s['id'] ?></td>
            <td><?= htmlspecialchars($s['cashier'] ?? '-') ?></td>
            <td class="right"><?= htmlspecialchars($settings['currency'] ?? 'USD') ?> <?= number_format((float)$s['total'], 2) ?></td>
            <td><?= htmlspecialchars($s['payment_method']) ?></td>
            <td><?= htmlspecialchars($s['status']) ?></td>
            <td><?= htmlspecialchars($s['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>
