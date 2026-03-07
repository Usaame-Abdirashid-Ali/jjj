<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Sales Report</h4>
    <div class="text-muted small">Filter by date range and export PDF/Excel</div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary"
       href="<?= site_url('admin/export/sales/pdf?from=' . urlencode($from) . '&to=' . urlencode($to)) ?>">
      <i class="bi bi-file-earmark-pdf me-1"></i> PDF
    </a>
    <a class="btn btn-outline-success"
       href="<?= site_url('admin/export/sales/excel?from=' . urlencode($from) . '&to=' . urlencode($to)) ?>">
      <i class="bi bi-file-earmark-excel me-1"></i> Excel
    </a>
  </div>
</div>

<form class="row g-2 mb-3" method="get" action="<?= site_url('admin/reports/sales') ?>">
  <div class="col-md-3">
    <label class="form-label small text-muted">From</label>
    <input class="form-control" type="date" name="from" value="<?= esc($from) ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label small text-muted">To</label>
    <input class="form-control" type="date" name="to" value="<?= esc($to) ?>">
  </div>
  <div class="col-md-3 d-flex align-items-end">
    <button class="btn btn-primary w-100">
      <i class="bi bi-filter me-1"></i> Apply
    </button>
  </div>
</form>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card card-soft p-3">
      <div class="text-muted small">Total Orders</div>
      <div class="fs-4 fw-bold"><?= (int) $orders ?></div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card card-soft p-3">
      <div class="text-muted small">Total Revenue</div>
      <div class="fs-4 fw-bold">
        <?= esc($settings['currency'] ?? 'USD') ?> <?= number_format((float) $revenue, 2) ?>
      </div>
    </div>
  </div>
</div>

<div class="card card-soft mt-3">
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
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr>
              <td colspan="6" class="text-muted">No sales found in this range.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($rows as $s): ?>
              <tr>
                <td class="fw-semibold">#<?= (int) $s['id'] ?></td>
                <td><?= esc($s['cashier'] ?? '-') ?></td>
                <td class="text-end fw-semibold">
                  <?= esc($settings['currency'] ?? 'USD') ?> <?= number_format((float) $s['total'], 2) ?>
                </td>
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