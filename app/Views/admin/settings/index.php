<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">System Settings</h4>
    <div class="text-muted small">Company + POS configuration</div>
  </div>
</div>

<div class="card card-soft">
  <div class="card-body">
    <form method="post" action="<?= site_url('admin/settings/update') ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Company / Store Name</label>
          <input class="form-control" name="company_name" value="<?= esc(old('company_name', $settings['company_name'] ?? '')) ?>" required>
        </div>

        <div class="col-md-3">
          <label class="form-label">Currency</label>
          <input class="form-control" name="currency" value="<?= esc(old('currency', $settings['currency'] ?? 'USD')) ?>" required>
          <div class="form-text">Example: USD, SOS, KES</div>
        </div>

        <div class="col-md-3">
          <label class="form-label">Low Stock Threshold</label>
          <input class="form-control" type="number" name="low_stock_threshold"
                 value="<?= esc(old('low_stock_threshold', $settings['low_stock_threshold'] ?? 5)) ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Receipt Footer Text</label>
          <textarea class="form-control" name="receipt_footer" rows="3"><?= esc(old('receipt_footer', $settings['receipt_footer'] ?? '')) ?></textarea>
        </div>

        <div class="col-md-6">
          <label class="form-label">Logo (JPG/PNG/WEBP, max 2MB)</label>
          <input class="form-control" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp">

          <?php if (!empty($settings['logo'])): ?>
            <div class="mt-2">
              <div class="text-muted small mb-1">Current Logo</div>
              <img src="<?= base_url($settings['logo']) ?>" style="width:90px;height:90px;object-fit:cover;border-radius:16px;">
            </div>
          <?php endif; ?>
        </div>
      </div>

      <button class="btn btn-primary mt-4">
        <i class="bi bi-check2 me-1"></i> Save Settings
      </button>
    </form>

    <div class="text-muted small mt-3">
      Settings cache refreshes automatically after save.
    </div>
  </div>
</div>

<?= $this->endSection() ?>
