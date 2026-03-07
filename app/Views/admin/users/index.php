<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Users</h4>
    <div class="text-muted small">Admin & Sales Staff management</div>
  </div>
  <a class="btn btn-primary" href="<?= site_url('admin/users/create') ?>">
    <i class="bi bi-plus-lg me-1"></i> Add User
  </a>
</div>

<form class="row g-2 mb-3" method="get" action="<?= site_url('admin/users') ?>">
  <div class="col-md-6">
    <input class="form-control" name="q" placeholder="Search name/email/phone/role..." value="<?= esc($q) ?>">
  </div>
  <div class="col-md-2">
    <button class="btn btn-outline-secondary w-100"><i class="bi bi-search me-1"></i> Search</button>
  </div>
  <div class="col-md-2">
    <a class="btn btn-outline-dark w-100" href="<?= site_url('admin/users') ?>">Clear</a>
  </div>
</form>

<div class="card card-soft">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rows)): ?>
            <tr><td colspan="6" class="text-muted">No users found.</td></tr>
          <?php else: ?>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= (int)$r['id'] ?></td>
                <td class="fw-semibold"><?= esc($r['name']) ?></td>
                <td><?= esc($r['email']) ?></td>
                <td><span class="badge bg-primary"><?= esc($r['role'] ?? '-') ?></span></td>
                <td><span class="badge <?= $r['status']==='ACTIVE'?'bg-success':'bg-secondary' ?>"><?= esc($r['status']) ?></span></td>
                <td class="text-end">
                  <a class="btn btn-outline-primary btn-sm" href="<?= site_url('admin/users/edit/'.$r['id']) ?>">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form class="d-inline" method="post" action="<?= site_url('admin/users/delete/'.$r['id']) ?>"
                        onsubmit="return confirm('Delete this user? (soft delete)');">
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
