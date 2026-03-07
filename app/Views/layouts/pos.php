<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'POS') ?> | Mobile Store POS</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    :root { --radius: 16px; }
    body { background: #f5f6f8; }
    .card-soft { border: 0; border-radius: var(--radius); box-shadow: 0 10px 26px rgba(0,0,0,.06); }
    .btn, .form-control, .form-select { border-radius: 12px; }
    .pos-search { font-size: 1.05rem; }
  </style>
</head>
<body>

  <?= $this->include('partials/topbar') ?>

  <div class="container-fluid p-3 p-lg-4">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>