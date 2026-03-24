<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="row g-4 mb-4">
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#fde8e8">🛒</div>
      <div class="stat-value"><?php echo e($stats['total_orders']); ?></div>
      <div class="stat-label">Total Orders</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#d1fae5">💰</div>
      <div class="stat-value">₱<?php echo e(number_format($stats['total_revenue'], 0)); ?></div>
      <div class="stat-label">Total Revenue</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#ede9fe">👥</div>
      <div class="stat-value"><?php echo e($stats['total_customers']); ?></div>
      <div class="stat-label">Customers</div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="stat-card">
      <div class="stat-icon" style="background:#fef3c7">📦</div>
      <div class="stat-value"><?php echo e($stats['total_products']); ?></div>
      <div class="stat-label">Products</div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-md-8">
    <div class="card-gh">
      <div class="card-gh-header">
        <h3 class="card-gh-title">Recent Orders</h3>
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-sm btn-outline-secondary">View All</a>
      </div>
      <table class="table table-hover">
        <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th></th></tr></thead>
        <tbody>
          <?php $__currentLoopData = $recent_orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr>
            <td><code><?php echo e($order->order_number); ?></code></td>
            <td><?php echo e($order->user->name); ?></td>
            <td>₱<?php echo e(number_format($order->total, 2)); ?></td>
            <td><span class="badge bg-<?php echo e($order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning')); ?>"><?php echo e(ucfirst($order->status)); ?></span></td>
            <td><a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="btn btn-sm btn-outline-primary">View</a></td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card-gh">
      <div class="card-gh-header">
        <h3 class="card-gh-title">Quick Actions</h3>
      </div>
      <div class="d-grid gap-2">
        <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-gh btn-gh-primary">+ Add Product</a>
        <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-gh btn-gh-success">+ Add User</a>
        <a href="<?php echo e(route('admin.charts.index')); ?>" class="btn btn-gh btn-gh-warning">📊 View Charts</a>
        <a href="<?php echo e(route('admin.reviews.index')); ?>" class="btn btn-outline-secondary">⭐ Manage Reviews</a>
      </div>
    </div>

    <div class="card-gh">
      <div class="card-gh-header">
        <h3 class="card-gh-title">Top Products</h3>
      </div>
      <?php $__currentLoopData = $top_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="d-flex align-items-center gap-3 mb-3">
          <img src="<?php echo e($product->primaryPhotoUrl()); ?>" style="width:40px;height:40px;border-radius:8px;object-fit:cover;"/>
          <div class="flex-1">
            <div style="font-weight:600;font-size:0.9rem;"><?php echo e($product->name); ?></div>
            <div style="color:#999;font-size:0.8rem;"><?php echo e($product->totalSold()); ?> sold</div>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\gh-delights\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>