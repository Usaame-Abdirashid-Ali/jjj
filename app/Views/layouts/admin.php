<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Admin') ?> | Mobile Store POS</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    :root { --sidebar-w: 280px; --radius: 16px; }
    body { background:#f5f6f8; }
    .sidebar-wrap {
      width: var(--sidebar-w);
      position: fixed; top: 0; bottom: 0; left: 0;
      background: #fff; border-right: 1px solid #e9ecef;
      overflow-y: auto;
    }
    .content-wrap {
      margin-left: var(--sidebar-w);
      min-height: 100vh;
    }
    .card-soft {
      border: 0; border-radius: var(--radius);
      box-shadow: 0 10px 26px rgba(0,0,0,.06);
    }
    @media (max-width: 991.98px){
      .sidebar-wrap { display:none; }
      .content-wrap { margin-left: 0; }
    }
  </style>
</head>
<body>

  <!-- Desktop fixed sidebar -->
  <aside class="sidebar-wrap d-none d-lg-block">
    <?= $this->include('partials/sidebar_admin') ?>
  </aside>

  <!-- Mobile offcanvas sidebar -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title">Menu</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
      <?= $this->include('partials/sidebar_admin') ?>
    </div>
  </div>

  <main class="content-wrap">
    <?= $this->include('partials/topbar') ?>

    <div class="container-fluid p-3 p-lg-4">
      <?= $this->include('partials/flash') ?>
      <?= $this->renderSection('content') ?>
    </div>
  </main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
