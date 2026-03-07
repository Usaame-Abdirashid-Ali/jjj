<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Dashboard</h4>
    <div class="text-muted">Today: <?= date('Y-m-d') ?></div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= site_url('admin/reports/sales') ?>"><i class="bi bi-bar-chart me-1"></i>Reports</a>
    <a class="btn btn-primary" href="<?= site_url('pos') ?>"><i class="bi bi-receipt me-1"></i>Open POS</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-6 col-lg-4 col-xl-2">
    <div class="card card-soft p-3">
      <div class="text-muted small">Sales Today</div>
      <div class="fs-4 fw-bold"><?= (int)$kpi['salesToday'] ?></div>
    </div>
  </div>

  <div class="col-6 col-lg-4 col-xl-2">
    <div class="card card-soft p-3">
      <div class="text-muted small">Revenue Today</div>
      <div class="fs-4 fw-bold"><?= esc($settings['currency'] ?? 'USD') ?> <?= number_format((float)$kpi['revenueToday'], 2) ?></div>
    </div>
  </div>

  <div class="col-6 col-lg-4 col-xl-2">
    <div class="card card-soft p-3">
      <div class="text-muted small">Total Orders</div>
      <div class="fs-4 fw-bold"><?= (int)$kpi['totalOrders'] ?></div>
    </div>
  </div>

  <div class="col-6 col-lg-4 col-xl-2">
    <div class="card card-soft p-3">
      <div class="text-muted small">Products</div>
      <div class="fs-4 fw-bold"><?= (int)$kpi['totalProducts'] ?></div>
    </div>
  </div>

  <div class="col-6 col-lg-4 col-xl-2">
    <div class="card card-soft p-3">
      <div class="text-muted small">Users</div>
      <div class="fs-4 fw-bold"><?= (int)$kpi['totalUsers'] ?></div>
    </div>
  </div>

  <div class="col-6 col-lg-4 col-xl-2">
    <div class="card card-soft p-3">
      <div class="text-muted small">Low Stock</div>
      <div class="fs-4 fw-bold text-danger"><?= (int)$kpi['lowStockCount'] ?></div>
    </div>
  </div>
</div>

<div class="card card-soft mt-4">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div class="fw-semibold">Recent Sales</div>
      <a class="small text-decoration-none" href="<?= site_url('admin/reports/sales') ?>">View all</a>
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Cashier</th>
            <th>Total</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentSales)): ?>
            <tr><td colspan="6" class="text-muted">No sales yet</td></tr>
          <?php else: ?>
            <?php foreach ($recentSales as $s): ?>
              <tr>
                <td><?= (int)$s['id'] ?></td>
                <td><?= esc($s['cashier'] ?? '-') ?></td>
                <td class="fw-semibold"><?= esc($settings['currency'] ?? 'USD') ?> <?= number_format((float)$s['total'], 2) ?></td>
                <td><?= esc($s['payment_method']) ?></td>
                <td><span class="badge bg-secondary"><?= esc($s['status']) ?></span></td>
                <td class="text-muted"><?= esc($s['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

<?= $this->endSection() ?>
