<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h4 class="mb-3">Edit Product</h4>

<div class="card card-soft">
  <div class="card-body">
    <form method="post" action="<?= site_url('admin/products/update/'.$row['id']) ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Category</label>
          <select class="form-select" name="category_id" required>
            <?php foreach ($cats as $c): ?>
              <option value="<?= (int)$c['id'] ?>" <?= ((int)$row['category_id']===(int)$c['id'])?'selected':'' ?>>
                <?= esc($c['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Status</label>
          <select class="form-select" name="status" required>
            <option value="ACTIVE" <?= $row['status']==='ACTIVE'?'selected':'' ?>>ACTIVE</option>
            <option value="INACTIVE" <?= $row['status']==='INACTIVE'?'selected':'' ?>>INACTIVE</option>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input class="form-control" name="name" value="<?= esc($row['name']) ?>" required>
        </div>

        <div class="col-md-3">
          <label class="form-label">SKU</label>
          <input class="form-control" name="sku" value="<?= esc($row['sku']) ?>" required>
        </div>

        <div class="col-md-3">
          <label class="form-label">Barcode</label>
          <input class="form-control" name="barcode" value="<?= esc($row['barcode'] ?? '') ?>">
        </div>

        <div class="col-md-3">
          <label class="form-label">Price</label>
          <input class="form-control" name="price" type="number" step="0.01" value="<?= esc($row['price']) ?>" required>
        </div>

        <div class="col-md-3">
          <label class="form-label">Stock Qty</label>
          <input class="form-control" name="stock_qty" type="number" value="<?= esc($row['stock_qty']) ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Replace Image (optional)</label>
          <input class="form-control" name="image" type="file" accept=".jpg,.jpeg,.png,.webp">
          <?php if (!empty($row['image'])): ?>
            <div class="mt-2">
              <img src="<?= base_url($row['image']) ?>" style="width:84px;height:84px;object-fit:cover;border-radius:16px;">
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i> Update</button>
        <a class="btn btn-outline-secondary" href="<?= site_url('admin/products') ?>">Back</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
