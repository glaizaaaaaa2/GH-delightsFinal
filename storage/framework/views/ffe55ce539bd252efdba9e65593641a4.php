<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startPush('styles'); ?>
<style>
.auth-section {
  min-height: 100vh; display: flex; align-items: center; justify-content: center;
  background: linear-gradient(135deg, #fde8e8, #fdf6ee);
  padding: 60px 20px;
}
.auth-card {
  background: #fff; border-radius: 24px; padding: 48px;
  box-shadow: 0 20px 60px rgba(74,44,20,0.12); width: 100%; max-width: 420px;
}
.auth-logo { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 700; color: var(--brown-dark); text-align: center; margin-bottom: 8px; }
.auth-logo span { color: var(--accent); font-style: italic; }
.auth-subtitle { text-align: center; color: var(--text-soft); font-size: 0.9rem; margin-bottom: 36px; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<section class="auth-section">
  <div class="auth-card">
    <div class="auth-logo">GH <span>Delights</span></div>
    <p class="auth-subtitle">Welcome back! Sign in to continue.</p>

    <?php if($errors->any()): ?>
      <div class="alert-gh error" style="margin-bottom:20px"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>">
      <?php echo csrf_field(); ?>
      <div class="mb-3">
        <label class="form-label-gh">Email Address</label>
        <input type="email" name="email" class="form-control-gh" value="<?php echo e(old('email')); ?>" required autofocus/>
      </div>
      <div class="mb-4">
        <label class="form-label-gh">Password</label>
        <input type="password" name="password" class="form-control-gh" required/>
      </div>
      <div class="mb-4 d-flex align-items-center gap-2">
        <input type="checkbox" name="remember" id="remember" class="form-check-input"/>
        <label for="remember" style="font-size:0.9rem;color:var(--text-soft)">Remember me</label>
      </div>
      <button type="submit" class="btn-primary-gh w-100" style="text-align:center">Sign In</button>
    </form>

    <p style="text-align:center;margin-top:24px;font-size:0.9rem;color:var(--text-soft)">
      Don't have an account? <a href="<?php echo e(route('register')); ?>" style="color:var(--accent);font-weight:700">Register</a>
    </p>
  </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\gh-delights\resources\views/auth/login.blade.php ENDPATH**/ ?>