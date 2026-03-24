<?php $__env->startSection('title', 'Users'); ?>
<?php $__env->startSection('page-title', 'User Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="card-gh">
  <div class="card-gh-header">
    <h3 class="card-gh-title">All Users</h3>
    <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-gh btn-gh-primary">+ Add User</a>
  </div>
  <table id="usersTable" class="table table-hover w-100">
    <thead>
      <tr><th>Avatar</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr>
    </thead>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$('#usersTable').DataTable({
  processing: true, serverSide: true,
  ajax: '<?php echo e(route('admin.users.index')); ?>',
  columns: [
    { data: 'avatar', orderable: false, searchable: false },
    { data: 'name' },
    { data: 'email' },
    { data: 'role_badge', orderable: false, searchable: false },
    { data: 'status_badge', orderable: false, searchable: false },
    { data: 'created_at', render: d => d ? d.substring(0,10) : '-' },
    { data: 'actions', orderable: false, searchable: false },
  ],
  pageLength: 15,
});

function toggleStatus(userId) {
  fetch(`/admin/users/${userId}/toggle-status`, {
    method: 'PATCH',
    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
  }).then(() => $('#usersTable').DataTable().ajax.reload());
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\gh-delights\resources\views/admin/users/index.blade.php ENDPATH**/ ?>