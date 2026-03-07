<div class="sidebar p-3">
  
  <!-- Header -->
  <div class="d-flex align-items-center gap-2 mb-3">
    <div class="rounded-3 bg-primary text-white d-grid place-items-center" style="width:42px;height:42px;">
      <i class="bi bi-phone fs-5"></i>
    </div>
    <div>
      <div class="fw-bold">Admin Panel</div>
      <div class="text-muted small">
        <?= esc(current_user()['email'] ?? '') ?>
      </div>
    </div>
  </div>

  <!-- Navigation -->
  <div class="list-group list-group-flush">

    <a class="list-group-item list-group-item-action" 
       href="<?= site_url('admin/dashboard') ?>">
      <i class="bi bi-speedometer2 me-2"></i>Dashboard
    </a>

    <a class="list-group-item list-group-item-action" 
       href="<?= site_url('pos') ?>">
      <i class="bi bi-receipt me-2"></i>POS
    </a>

    <a class="list-group-item list-group-item-action" 
       href="<?= site_url('admin/sales') ?>">
      <i class="bi bi-bag-check me-2"></i>Sales
    </a>
    
     <a class="list-group-item list-group-item-action" 
       href="<?= site_url('admin/categories') ?>">
      <i class="bi bi-tags me-2"></i>Categories
    </a>
    

    <a class="list-group-item list-group-item-action" 
       href="<?= site_url('admin/products') ?>">
      <i class="bi bi-box-seam me-2"></i>Products
    </a>

   

    <a class="list-group-item list-group-item-action" 
       href="<?= site_url('admin/users') ?>">
      <i class="bi bi-people me-2"></i>Users
    </a>

    <a class="list-group-item list-group-item-action" 
       href="<?= site_url('admin/reports/sales') ?>">
      <i class="bi bi-bar-chart me-2"></i>Reports
    </a>

    <!-- Notifications (Added) -->
    <a class="list-group-item list-group-item-action" 
       href="<?= site_url('notifications') ?>">
      <i class="bi bi-bell me-2"></i>Notifications
    </a>

    <a class="list-group-item list-group-item-action" 
       href="<?= site_url('admin/settings') ?>">
      <i class="bi bi-sliders me-2"></i>Settings
    </a>

  </div>

</div>
