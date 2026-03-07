<?= $this->extend(is_admin() ? 'layouts/admin' : 'layouts/pos') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">My Profile</h4>
    <div class="text-muted small">Update profile and change password</div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card card-soft">
      <div class="card-body">
        <div class="fw-semibold mb-3">Profile Info</div>

        <form method="post" action="<?= site_url('profile/update') ?>">
          <?= csrf_field() ?>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Name</label>
              <input class="form-control" name="name" value="<?= esc(old('name', $userRow['name'])) ?>" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input class="form-control" type="email" name="email" value="<?= esc(old('email', $userRow['email'])) ?>" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Phone</label>
              <input class="form-control" name="phone" value="<?= esc(old('phone', $userRow['phone'] ?? '')) ?>">
            </div>

            <div class="col-md-6">
              <label class="form-label">Address</label>
              <input class="form-control" name="address" value="<?= esc(old('address', $userRow['address'] ?? '')) ?>">
            </div>
          </div>

          <button class="btn btn-primary mt-4">
            <i class="bi bi-save me-1"></i> Save Changes
          </button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card card-soft">
      <div class="card-body">
        <div class="fw-semibold mb-3">Change Password (Plain)</div>

        <form method="post" action="<?= site_url('profile/password') ?>">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label">Current Password</label>
            <input class="form-control" name="current_password" type="password" required>
          </div>

          <div class="mb-3">
            <label class="form-label">New Password</label>
            <input class="form-control" name="new_password" type="password" required>
            <div class="form-text">Min 3 characters.</div>
          </div>

          <button class="btn btn-outline-primary w-100">
            <i class="bi bi-key me-1"></i> Change Password
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
