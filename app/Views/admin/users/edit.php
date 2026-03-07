<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h4 class="mb-3">Edit User</h4>

<div class="card card-soft">
  <div class="card-body">
    <form method="post" action="<?= site_url('admin/users/update/'.$row['id']) ?>">
      <?= csrf_field() ?>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Role</label>
          <select class="form-select" name="role_id" required>
            <?php foreach ($roles as $r): ?>
              <option value="<?= (int)$r['id'] ?>" <?= ((int)$row['role_id']===(int)$r['id'])?'selected':'' ?>>
                <?= esc($r['name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Status</label>
          <select class="form-select" name="status" required>
            <option value="ACTIVE" <?= $row['status']==='ACTIVE'?'selected':'' ?>>ACTIVE</option>
            <option value="DISABLED" <?= $row['status']==='DISABLED'?'selected':'' ?>>DISABLED</option>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Name</label>
          <input class="form-control" name="name" value="<?= esc($row['name']) ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" value="<?= esc($row['email']) ?>" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Phone</label>
          <input class="form-control" name="phone" value="<?= esc($row['phone'] ?? '') ?>">
        </div>

        <div class="col-md-6">
          <label class="form-label">Address</label>
          <input class="form-control" name="address" value="<?= esc($row['address'] ?? '') ?>">
        </div>

        <div class="col-md-6">
          <label class="form-label">New Password (optional, plain)</label>
          <input class="form-control" name="password" placeholder="Leave blank to keep old password">
        </div>
      </div>

      <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary"><i class="bi bi-check2 me-1"></i> Update</button>
        <a class="btn btn-outline-secondary" href="<?= site_url('admin/users') ?>">Back</a>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
