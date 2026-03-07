<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Sale #<?= (int)$sale['id'] ?></h4>
    <div class="text-muted small">Cashier: <?= esc($sale['cashier'] ?? '-') ?> • <?= esc($sale['created_at']) ?></div>
  </div>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-secondary" href="<?= site_url('admin/sales') ?>"><i class="bi bi-arrow-left me-1"></i> Back</a>
    <a class="btn btn-outline-danger" href="<?= site_url('admin/sales/invoice/pdf/'.$sale['id']) ?>">
      <i class="bi bi-file-earmark-pdf me-1"></i> Invoice PDF
    </a>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card card-soft">
      <div class="card-body">
        <div class="fw-semibold mb-2">Items</div>

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Product</th>
                <th>SKU</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Unit</th>
                <th class="text-end">Line Total</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $it): ?>
                <tr>
                  <td class="fw-semibold"><?= esc($it['product_name'] ?? '-') ?></td>
                  <td class="text-muted"><?= esc($it['product_sku'] ?? '-') ?></td>
                  <td class="text-end"><?= (int)$it['qty'] ?></td>
                  <td class="text-end"><?= esc($settings['currency'] ?? 'USD') ?> <?= number_format((float)$it['unit_price'], 2) ?></td>
                  <td class="text-end fw-semibold"><?= esc($settings['currency'] ?? 'USD') ?> <?= number_format((float)$it['line_total'], 2) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <hr>

        <div class="d-flex justify-content-between">
          <div class="text-muted">Payment</div>
          <div class="fw-semibold"><?= esc($sale['payment_method']) ?></div>
        </div>
        <div class="d-flex justify-content-between mt-1">
          <div class="text-muted">Status</div>
          <div class="fw-semibold"><?= esc($sale['status']) ?></div>
        </div>
        <div class="d-flex justify-content-between mt-1">
          <div class="text-muted">Total</div>
          <div class="fs-5 fw-bold"><?= esc($settings['currency'] ?? 'USD') ?> <?= number_format((float)$sale['total'], 2) ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card card-soft">
      <div class="card-body">
        <div class="fw-semibold mb-2">Update Status</div>

        <form method="post" action="<?= site_url('admin/sales/status/'.$sale['id']) ?>">
          <?= csrf_field() ?>

          <label class="form-label">Order Status</label>
          <select class="form-select" name="status" required>
            <?php foreach ($allowedStatuses as $st): ?>
              <option value="<?= esc($st) ?>" <?= $sale['status']===$st?'selected':'' ?>>
                <?= esc($st) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <button class="btn btn-primary w-100 mt-3">
            <i class="bi bi-save me-1"></i> Save Status
          </button>
        </form>

        <div class="text-muted small mt-3">
          Updating status will create a notification and audit log entry.
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
