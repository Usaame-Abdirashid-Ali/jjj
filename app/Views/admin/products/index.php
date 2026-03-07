<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Products</h4>
    <div class="text-muted small">Manage products, stock, and images</div>
  </div>
  <a class="btn btn-primary" href="<?= site_url('admin/products/create') ?>">
    <i class="bi bi-plus-lg me-1"></i> Add Product
  </a>
</div>

<form class="row g-2 mb-3" method="get" action="<?= site_url('admin/products') ?>">
  <div class="col-md-6">
    <input class="form-control" name="q" placeholder="Search name / sku / barcode / category..." value="<?= esc($q) ?>">
  </div>
  <div class="col-md-2">
    <button class="btn btn-outline-secondary w-100"><i class="bi bi-search me-1"></i> Search</button>
  </div>
  <div class="col-md-2">
    <a class="btn btn-outline-dark w-100" href="<?= site_url('admin/products') ?>"><i class="bi bi-x-lg me-1"></i> Clear</a>
  </div>
</form>

<div class="card card-soft">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Image</th>
            <th>Name</th>
            <th>SKU</th>
            <th>Category</th>
            <th class="text-end">Price</th>
            <th class="text-end">Stock</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr><td colspan="9" class="text-muted">No products found.</td></tr>
          <?php else: ?>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= (int)$r['id'] ?></td>
                <td style="width:70px;">
                  <?php if (!empty($r['image'])): ?>
                    <img src="<?= base_url($r['image']) ?>" style="width:48px;height:48px;object-fit:cover;border-radius:12px;">
                  <?php else: ?>
                    <div class="bg-light border rounded-3 d-grid place-items-center" style="width:48px;height:48px;">
                      <i class="bi bi-image text-muted"></i>
                    </div>
                  <?php endif; ?>
                </td>
                <td class="fw-semibold"><?= esc($r['name']) ?></td>
                <td><?= esc($r['sku']) ?></td>
                <td><?= esc($r['category_name'] ?? '-') ?></td>
                <td class="text-end"><?= esc($settings['currency'] ?? 'USD') ?> <?= number_format((float)$r['price'], 2) ?></td>
                <td class="text-end"><?= (int)$r['stock_qty'] ?></td>
                <td>
                  <span class="badge <?= $r['status']==='ACTIVE'?'bg-success':'bg-secondary' ?>">
                    <?= esc($r['status']) ?>
                  </span>
                </td>
                <td class="text-end">
                  <a class="btn btn-outline-primary btn-sm" href="<?= site_url('admin/products/edit/'.$r['id']) ?>">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form class="d-inline" method="post" action="<?= site_url('admin/products/delete/'.$r['id']) ?>"
                        onsubmit="return confirm('Delete this product? (soft delete)');">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                  </form>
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
