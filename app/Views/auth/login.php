<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Mobile Store POS</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    :root {
      --radius: 16px;
    }
    body {
      background: #f5f6f8;
      min-height: 100vh;
    }
    .login-card {
      border: 0;
      border-radius: var(--radius);
      box-shadow: 0 12px 30px rgba(0,0,0,.08);
    }
    .brand-badge {
      width: 54px;
      height: 54px;
      border-radius: 14px;
      display: grid;
      place-items: center;
      background: #0d6efd;
      color: #fff;
      font-size: 22px;
      box-shadow: 0 10px 20px rgba(13,110,253,.25);
    }
    .form-control, .btn {
      border-radius: 12px;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-12 col-md-7 col-lg-5">

      <div class="card login-card">
        <div class="card-body p-4 p-md-5">

          <div class="d-flex align-items-center gap-3 mb-4">
            <div class="brand-badge">
              <i class="bi bi-phone"></i>
            </div>
            <div>
              <div class="fw-bold fs-4">HIDAAYA PHONES</div>
              <div class="text-muted">Sign in to continue</div>
            </div>
          </div>

          <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
              <?= esc(session()->getFlashdata('error')) ?>
            </div>
          <?php endif; ?>

          <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
              <?= esc(session()->getFlashdata('success')) ?>
            </div>
          <?php endif; ?>

          <form method="post" action="<?= site_url('login') ?>">
            <?= csrf_field() ?>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input
                  type="email"
                  name="email"
                  class="form-control"
                  placeholder="admin@pos.local"
                  value="<?= esc(old('email')) ?>"
                  required
                >
              </div>
              <div class="form-text"></div>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input
                  type="password"
                  name="password"
                  class="form-control"
                  placeholder="Enter password"
                  required
                >
              </div>
              <div class="form-text"></div>
            </div>

            <button class="btn btn-primary w-100 py-2 fw-semibold" type="submit">
              <i class="bi bi-box-arrow-in-right me-1"></i> Login
            </button>
          </form>

          <div class="text-center mt-4 text-muted small">
            © <?= date('Y') ?> Mobile Store POS • Bosaso
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>