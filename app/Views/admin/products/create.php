<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h4 class="mb-3">Add Product</h4>

<div class="card card-soft">
  <div class="card-body">
    <form method="post" action="<?= site_url('admin/products/store') ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Category</label>
          <select class="form-select" name="category_id" required>
            <option value="">Select</option>
            <?php foreach ($cats as $c): ?>
              <option value="<?= (int)$c['id'] ?>" <?= old('category_id')==$c['id']?'selected':'' ?>>
                <?= esc($c['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Status</label>
          <select class="form-select" name="status" required>
            <option value="ACTIVE" <?= old('status','ACTIVE')==='ACTIVE'?'selected':'' ?>>ACTIVE</option>
            <option value="INACTIVE" <?= old('status')==='INACTIVE'?'selected':'' ?>>INACTIVE</option>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input class="form-control" name="name" value="<?= esc(old('name')) ?>" required>
        </div>

        <div class="col-md-3">
          <label class="form-label">SKU</label>
          <input class="form-control" name="sku" value="<?= esc(old('sku')) ?>" required>
        </div>

        <div class="col-md-3">
          <label class="form-label">Barcode (optional)</label>
          <input class="form-control" name="barcode" value="<?= esc(old('barcode')) ?>">
        </div>

        <div class="col-md-3">
          <label class="form-label">Price</label>
          <input class="form-control" name="price" type="number" step="0.01" value="<?= esc(old('price','0')) ?>" required>
        </div>

        <div class="col-md-3">
          <label class="form-label">Stock Qty</label>
          <input class="form-control" name="stock_qty" type="number" value="<?= esc(old('stock_qty','0')) ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Image (JPG/PNG/WEBP, max 2MB)</label>
          <input class="form-control" name="image" type="file" accept=".jpg,.jpeg,.png,.webp">
        </div>
      </div>

      <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i> Save</button>
        <a class="btn btn-outline-secondary" href="<?= site_url('admin/products') ?>">Back</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
