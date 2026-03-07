<?= $this->extend(is_admin() ? 'layouts/admin' : 'layouts/pos') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h4 class="mb-0">Notifications</h4>
    <div class="text-muted small">Broadcast + your personal notifications</div>
  </div>

  <form method="post" action="<?= site_url('notifications/read-all') ?>">
    <?= csrf_field() ?>
    <button class="btn btn-outline-primary">
      <i class="bi bi-check2-all me-1"></i> Mark all read
    </button>
  </form>
</div>

<div class="row g-3">
  <?php if (empty($rows)): ?>
    <div class="col-12 text-muted">No notifications.</div>
  <?php else: ?>
    <?php foreach ($rows as $n): ?>
      <div class="col-12 col-lg-6">
        <div class="card card-soft">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <div class="fw-semibold">
                  <?= esc($n['title']) ?>
                  <?php if ((int) $n['is_read'] === 0): ?>
                    <span class="badge bg-danger ms-2">NEW</span>
                  <?php endif; ?>
                </div>

                <div class="text-muted small mt-1">
                  <?= esc($n['message']) ?>
                </div>

                <div class="text-muted small mt-2">
                  <?= esc($n['created_at']) ?> • <?= esc($n['type']) ?>
                </div>
              </div>

              <div class="d-flex gap-1 align-items-start">
                <?php if ((int) $n['is_read'] === 0): ?>
                  <form method="post" action="<?= site_url('notifications/read/' . $n['id']) ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-secondary btn-sm" title="Mark as read">
                      <i class="bi bi-check2 me-1"></i> Read
                    </button>
                  </form>
                <?php else: ?>
                  <span class="badge bg-success">Read</span>
                <?php endif; ?>

                <form method="post"
                      action="<?= site_url('notifications/delete/' . $n['id']) ?>"
                      onsubmit="return confirm('Delete this notification?')">
                  <?= csrf_field() ?>
                  <button class="btn btn-outline-danger btn-sm" title="Delete notification">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<div class="mt-3"><?= $links ?></div>

<?= $this->endSection() ?>