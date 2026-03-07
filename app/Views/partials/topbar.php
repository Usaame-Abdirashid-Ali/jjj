<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
  <div class="container-fluid">

    <!-- Mobile menu button -->
    <button class="btn btn-outline-secondary d-lg-none me-2" type="button"
            data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
      <i class="bi bi-list"></i>
    </button>

    <span class="navbar-brand fw-semibold mb-0">
      <?= esc($settings['company_name'] ?? 'Mobile Store POS') ?>
    </span>

    <div class="ms-auto d-flex align-items-center gap-2">

      <!-- Notifications -->
      <div class="dropdown">
        <button class="btn btn-outline-secondary position-relative" data-bs-toggle="dropdown">
          <i class="bi bi-bell"></i>
          <?php if (!empty($unreadCount)): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
              <?= (int)$unreadCount ?>
            </span>
          <?php endif; ?>
        </button>

        <div class="dropdown-menu dropdown-menu-end p-0" style="width: 340px;">
          <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <div class="fw-semibold">Notifications</div>
            <a class="small text-decoration-none" href="<?= site_url('notifications') ?>">View all</a>
          </div>

          <div class="p-2" style="max-height: 320px; overflow:auto;">
            <?php if (empty($latestNotifs)): ?>
              <div class="text-muted small p-2">No notifications</div>
            <?php else: ?>
              <?php foreach ($latestNotifs as $n): ?>
                <div class="p-2 rounded border mb-2">
                  <div class="fw-semibold small"><?= esc($n['title']) ?></div>
                  <div class="text-muted small"><?= esc($n['message']) ?></div>
                  <div class="text-muted small mt-1"><?= esc($n['created_at']) ?></div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- User dropdown -->
      <div class="dropdown">
        <button class="btn btn-outline-primary" data-bs-toggle="dropdown">
          <i class="bi bi-person-circle me-1"></i>
          <?= esc(current_user()['name'] ?? 'User') ?>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="<?= site_url('profile') ?>"><i class="bi bi-gear me-2"></i>Profile</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="<?= site_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
      </div>

    </div>
  </div>
</nav>
