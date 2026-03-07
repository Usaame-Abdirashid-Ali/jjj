<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Categories</h4>
    <div class="text-muted small">Add, edit, delete categories</div>
  </div>
</div>

<form class="row g-2 mb-3" method="get" action="<?= site_url('admin/categories') ?>">
  <div class="col-md-6">
    <input class="form-control" name="q" placeholder="Search category..." value="<?= esc($q) ?>">
  </div>
  <div class="col-md-2">
    <button class="btn btn-outline-secondary w-100"><i class="bi bi-search me-1"></i> Search</button>
  </div>
  <div class="col-md-2">
    <a class="btn btn-outline-dark w-100" href="<?= site_url('admin/categories') ?>">Clear</a>
  </div>
</form>

<div class="card card-soft mb-3">
  <div class="card-body">
    <form method="post" action="<?= site_url('admin/categories/store') ?>" class="row g-2">
      <?= csrf_field() ?>
      <div class="col-md-6">
        <input class="form-control" name="name" placeholder="New category name" required>
      </div>
      <div class="col-md-3">
        <select class="form-select" name="status" required>
          <option value="ACTIVE">ACTIVE</option>
          <option value="INACTIVE">INACTIVE</option>
        </select>
      </div>
      <div class="col-md-3">
        <button class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i> Add</button>
      </div>
    </form>
  </div>
</div>

<div class="card card-soft">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr><td colspan="4" class="text-muted">No categories found.</td></tr>
          <?php else: ?>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= (int)$r['id'] ?></td>
                <td class="fw-semibold"><?= esc($r['name']) ?></td>
                <td><span class="badge <?= $r['status']==='ACTIVE'?'bg-success':'bg-secondary' ?>"><?= esc($r['status']) ?></span></td>
                <td class="text-end">
                  <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= (int)$r['id'] ?>">
                    <i class="bi bi-pencil"></i>
                  </button>

                  <form class="d-inline" method="post" action="<?= site_url('admin/categories/delete/'.$r['id']) ?>"
                        onsubmit="return confirm('Delete this category? (soft delete)');">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>

              <!-- Edit Modal -->
              <div class="modal fade" id="editModal<?= (int)$r['id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form method="post" action="<?= site_url('admin/categories/update/'.$r['id']) ?>">
                      <?= csrf_field() ?>
                      <div class="modal-header">
                        <h5 class="modal-title">Edit Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <label class="form-label">Name</label>
                        <input class="form-control" name="name" value="<?= esc($r['name']) ?>" required>

                        <label class="form-label mt-3">Status</label>
                        <select class="form-select" name="status" required>
                          <option value="ACTIVE" <?= $r['status']==='ACTIVE'?'selected':'' ?>>ACTIVE</option>
                          <option value="INACTIVE" <?= $r['status']==='INACTIVE'?'selected':'' ?>>INACTIVE</option>
                        </select>
                      </div>
                      <div class="modal-footer">
                        <button class="btn btn-primary">Save</button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="mt-3"><?= $links ?></div>
  </div>
</div>

<?= $this->endSection() ?>
