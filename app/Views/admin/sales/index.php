<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Sales</h4>
    <div class="text-muted small">View sales, update order status, print invoice</div>
  </div>
</div>

<form class="row g-2 mb-3" method="get" action="<?= site_url('admin/sales') ?>">
  <div class="col-md-6">
    <input class="form-control" name="q" placeholder="Search sale #, cashier, status, payment..." value="<?= esc($q) ?>">
  </div>
  <div class="col-md-2">
    <button class="btn btn-outline-secondary w-100"><i class="bi bi-search me-1"></i> Search</button>
  </div>
  <div class="col-md-2">
    <a class="btn btn-outline-dark w-100" href="<?= site_url('admin/sales') ?>">Clear</a>
  </div>
</form>

<div class="card card-soft">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>Sale #</th>
            <th>Cashier</th>
            <th class="text-end">Total</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Date</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr><td colspan="7" class="text-muted">No sales found.</td></tr>
          <?php else: ?>
            <?php foreach ($rows as $s): ?>
              <tr>
                <td class="fw-semibold">#<?= (int)$s['id'] ?></td>
                <td><?= esc($s['cashier'] ?? '-') ?></td>
                <td class="text-end fw-semibold"><?= esc($settings['currency'] ?? 'USD') ?> <?= number_format((float)$s['total'], 2) ?></td>
                <td><?= esc($s['payment_method']) ?></td>
                <td><span class="badge bg-secondary"><?= esc($s['status']) ?></span></td>
                <td class="text-muted"><?= esc($s['created_at']) ?></td>
                <td class="text-end">
                  <a class="btn btn-outline-primary btn-sm" href="<?= site_url('admin/sales/view/'.$s['id']) ?>">
                    <i class="bi bi-eye"></i>
                  </a>
                  <a class="btn btn-outline-secondary btn-sm" href="<?= site_url('admin/sales/invoice/pdf/'.$s['id']) ?>">
                    <i class="bi bi-file-earmark-pdf"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="mt-3"><?= $links ?></div>
  </div>
</div>

<?= $this->endSection() ?>
