<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>"/>
  <title><?php echo $__env->yieldContent('title', 'Admin'); ?> — GH Delights</title>

  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>

  <style>
    :root {
      --brown-dark: #4a2c14; --accent: #c97b5a;
      --beige-warm: #e8c99a; --cream: #fff9f4;
      --pink-light: #fde8e8; --beige-mid: #f5e6d0;
    }
    body { font-family: 'Lato', sans-serif; background: #f8f4f0; }
    .sidebar {
      width: 260px; min-height: 100vh; background: var(--brown-dark);
      position: fixed; top: 0; left: 0; padding: 0; z-index: 100;
      display: flex; flex-direction: column;
    }
    .sidebar-brand {
      padding: 28px 24px 20px; border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .sidebar-brand a {
      font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700;
      color: #fff; text-decoration: none;
    }
    .sidebar-brand span { color: var(--beige-warm); font-style: italic; }
    .sidebar-brand small { display: block; color: rgba(255,255,255,0.4); font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; margin-top: 4px; }
    .sidebar-nav { padding: 16px 0; flex: 1; overflow-y: auto; }
    .nav-section-title {
      padding: 12px 24px 6px; font-size: 0.7rem; font-weight: 700;
      letter-spacing: 0.15em; text-transform: uppercase; color: rgba(255,255,255,0.3);
    }
    .sidebar-nav a {
      display: flex; align-items: center; gap: 12px;
      padding: 12px 24px; color: rgba(255,255,255,0.7);
      text-decoration: none; font-size: 0.9rem; font-weight: 500;
      transition: all 0.2s; border-left: 3px solid transparent;
    }
    .sidebar-nav a:hover, .sidebar-nav a.active {
      color: #fff; background: rgba(255,255,255,0.08);
      border-left-color: var(--beige-warm);
    }
    .sidebar-nav a i { font-size: 1rem; opacity: 0.8; }
    .main-content { margin-left: 260px; min-height: 100vh; }
    .topbar {
      background: #fff; padding: 16px 32px;
      display: flex; align-items: center; justify-content: space-between;
      border-bottom: 1px solid #e8e0d8; position: sticky; top: 0; z-index: 50;
      box-shadow: 0 2px 8px rgba(74,44,20,0.06);
    }
    .topbar-title { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: var(--brown-dark); }
    .topbar-user { display: flex; align-items: center; gap: 10px; color: #666; font-size: 0.9rem; }
    .content-area { padding: 32px; }
    .card-gh {
      background: #fff; border-radius: 16px; padding: 28px;
      box-shadow: 0 2px 16px rgba(74,44,20,0.06);
      border: 1px solid rgba(232,192,154,0.2); margin-bottom: 24px;
    }
    .card-gh-header {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 24px; padding-bottom: 16px;
      border-bottom: 1px solid #f0e8e0;
    }
    .card-gh-title { font-family: 'Playfair Display', serif; font-size: 1.2rem; color: var(--brown-dark); }
    .stat-card {
      background: #fff; border-radius: 16px; padding: 24px;
      box-shadow: 0 2px 16px rgba(74,44,20,0.06);
      border: 1px solid rgba(232,192,154,0.2);
    }
    .stat-card .stat-icon {
      width: 50px; height: 50px; border-radius: 12px;
      display: flex; align-items: center; justify-content: center; font-size: 1.4rem;
      margin-bottom: 16px;
    }
    .stat-card .stat-value { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--brown-dark); font-weight: 700; }
    .stat-card .stat-label { font-size: 0.8rem; color: #999; text-transform: uppercase; letter-spacing: 0.1em; }
    .btn-gh { padding: 10px 24px; border-radius: 30px; font-weight: 700; font-size: 0.85rem; letter-spacing: 0.05em; border: none; cursor: pointer; transition: all 0.2s; }
    .btn-gh-primary { background: var(--brown-dark); color: #fff; }
    .btn-gh-primary:hover { background: var(--accent); }
    .btn-gh-danger { background: #ef4444; color: #fff; }
    .btn-gh-warning { background: #f59e0b; color: #fff; }
    .btn-gh-success { background: #10b981; color: #fff; }
  </style>

  <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-brand">
    <a href="<?php echo e(route('admin.dashboard')); ?>">GH <span>Delights</span></a>
    <small>Admin Panel</small>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section-title">Overview</div>
    <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="<?php echo e(route('admin.charts.index')); ?>" class="<?php echo e(request()->routeIs('admin.charts*') ? 'active' : ''); ?>">
      <i class="bi bi-bar-chart-line"></i> Charts & Analytics
    </a>

    <div class="nav-section-title">Catalog</div>
    <a href="<?php echo e(route('admin.products.index')); ?>" class="<?php echo e(request()->routeIs('admin.products*') ? 'active' : ''); ?>">
      <i class="bi bi-box-seam"></i> Products / Services
    </a>

    <div class="nav-section-title">Users</div>
    <a href="<?php echo e(route('admin.users.index')); ?>" class="<?php echo e(request()->routeIs('admin.users*') ? 'active' : ''); ?>">
      <i class="bi bi-people"></i> Users
    </a>

    <div class="nav-section-title">Sales</div>
    <a href="<?php echo e(route('admin.orders.index')); ?>" class="<?php echo e(request()->routeIs('admin.orders*') ? 'active' : ''); ?>">
      <i class="bi bi-receipt"></i> Orders / Transactions
    </a>
    <a href="<?php echo e(route('admin.reviews.index')); ?>" class="<?php echo e(request()->routeIs('admin.reviews*') ? 'active' : ''); ?>">
      <i class="bi bi-star"></i> Reviews
    </a>

    <div style="padding: 24px 24px 16px; margin-top: auto;">
      <a href="<?php echo e(route('home')); ?>" style="color:rgba(255,255,255,0.5);font-size:0.85rem;">
        <i class="bi bi-arrow-left-circle"></i> Back to Shop
      </a>
    </div>
  </nav>
</aside>

<!-- MAIN -->
<div class="main-content">
  <div class="topbar">
    <div class="topbar-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></div>
    <div class="topbar-user">
      <img src="<?php echo e(Auth::user()->photoUrl()); ?>" style="width:36px;height:36px;border-radius:50%;object-fit:cover;"/>
      <?php echo e(Auth::user()->name); ?>

      <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline">
        <?php echo csrf_field(); ?>
        <button type="submit" style="background:none;border:none;cursor:pointer;color:#999;font-size:0.85rem;margin-left:8px;">Logout</button>
      </form>
    </div>
  </div>

  <div class="content-area">
    <?php if(session('success')): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo e(session('error')); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Admin\gh-delights\resources\views/layouts/admin.blade.php ENDPATH**/ ?>