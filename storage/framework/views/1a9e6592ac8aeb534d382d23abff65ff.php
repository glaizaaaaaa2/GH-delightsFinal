<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>"/>
  <title><?php echo $__env->yieldContent('title', 'GH Delights'); ?> — Artisan Pastry Shop</title>

  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Lato:wght@300;400;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>

  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --pink-light: #fde8e8;
      --pink-mid:   #f5c6c6;
      --pink-deep:  #e8a0a0;
      --beige-light:#fdf6ee;
      --beige-mid:  #f5e6d0;
      --beige-warm: #e8c99a;
      --brown:      #7c4f2f;
      --brown-dark: #4a2c14;
      --cream:      #fff9f4;
      --text:       #3d2214;
      --text-soft:  #7a5240;
      --accent:     #c97b5a;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Lato', sans-serif;
      background: var(--cream);
      color: var(--text);
      overflow-x: hidden;
    }

    /* ─── NAV ─────────────────────────────────────────────────────── */
    nav.main-nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
      display: flex; align-items: center; justify-content: space-between;
      padding: 18px 60px;
      background: rgba(253,230,230,0.85);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid rgba(232,160,160,0.25);
    }
    .nav-logo {
      font-family: 'Playfair Display', serif;
      font-size: 1.6rem; font-weight: 700;
      color: var(--brown-dark); letter-spacing: 0.02em; text-decoration: none;
    }
    .nav-logo span { color: var(--accent); font-style: italic; }
    .nav-links { display: flex; gap: 36px; list-style: none; align-items: center; }
    .nav-links a {
      text-decoration: none; font-size: 0.88rem; font-weight: 700;
      letter-spacing: 0.12em; text-transform: uppercase;
      color: var(--text-soft); transition: color 0.2s;
    }
    .nav-links a:hover { color: var(--accent); }
    .nav-cta {
      background: var(--brown-dark) !important;
      color: #fff !important; padding: 10px 24px;
      border-radius: 30px; transition: background 0.2s, transform 0.2s !important;
    }
    .nav-cta:hover { background: var(--accent) !important; transform: translateY(-1px); }
    .cart-count {
      background: var(--accent); color: #fff;
      border-radius: 50%; width: 20px; height: 20px;
      display: inline-flex; align-items: center; justify-content: center;
      font-size: 0.7rem; font-weight: 700; margin-left: 4px;
    }

    /* ─── MAIN CONTENT ───────────────────────────────────────────── */
    main { margin-top: 80px; min-height: calc(100vh - 80px - 80px); }

    /* ─── BUTTONS ─────────────────────────────────────────────────── */
    .btn-primary-gh {
      display: inline-block; padding: 14px 36px;
      background: var(--brown-dark); color: #fff; text-decoration: none;
      border-radius: 40px; font-weight: 700; font-size: 0.9rem;
      letter-spacing: 0.06em; transition: all 0.25s; border: none;
      box-shadow: 0 6px 24px rgba(74,44,20,0.18); cursor: pointer;
    }
    .btn-primary-gh:hover { background: var(--accent); transform: translateY(-2px); }
    .btn-outline-gh {
      display: inline-block; padding: 12px 32px;
      border: 2px solid var(--brown-dark); color: var(--brown-dark);
      text-decoration: none; border-radius: 40px; font-weight: 700;
      font-size: 0.9rem; letter-spacing: 0.06em; transition: all 0.25s;
      background: transparent; cursor: pointer;
    }
    .btn-outline-gh:hover { background: var(--brown-dark); color: #fff; }

    /* ─── CARDS ──────────────────────────────────────────────────── */
    .product-card {
      background: #fff;
      border-radius: 20px;
      padding: 32px 24px;
      text-align: center;
      transition: transform 0.3s, box-shadow 0.3s;
      box-shadow: 0 4px 20px rgba(74,44,20,0.08);
      border: 1px solid var(--beige-mid);
      position: relative;
    }
    .product-card:hover { transform: translateY(-6px); box-shadow: 0 16px 40px rgba(74,44,20,0.14); }
    .product-emoji { font-size: 3.5rem; display: block; margin-bottom: 16px; }
    .product-tag {
      display: inline-block; background: var(--pink-light);
      color: var(--accent); font-size: 0.72rem; font-weight: 700;
      letter-spacing: 0.1em; text-transform: uppercase;
      padding: 4px 12px; border-radius: 20px; margin-bottom: 10px;
    }
    .product-name { font-family: 'Playfair Display', serif; font-size: 1.15rem; font-weight: 600; color: var(--brown-dark); margin-bottom: 8px; }
    .product-desc { font-size: 0.88rem; color: var(--text-soft); line-height: 1.6; margin-bottom: 16px; }
    .product-price { font-size: 1.2rem; font-weight: 700; color: var(--accent); }

    /* ─── SECTION HELPERS ─────────────────────────────────────────── */
    .section-label {
      display: inline-flex; align-items: center; gap: 10px;
      font-size: 0.78rem; font-weight: 700; letter-spacing: 0.2em;
      text-transform: uppercase; color: var(--accent); margin-bottom: 14px;
    }
    .section-label::before, .section-label::after {
      content:''; display:block; height:1px; width:28px;
      background: var(--accent); opacity:0.5;
    }
    .section-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.8rem, 3vw, 2.6rem);
      color: var(--brown-dark); margin-bottom: 16px;
    }
    .section-title em { font-style: italic; color: var(--accent); }

    /* ─── ALERTS ─────────────────────────────────────────────────── */
    .alert-gh {
      padding: 14px 20px; border-radius: 12px; margin-bottom: 20px;
      font-size: 0.9rem; font-weight: 500;
    }
    .alert-gh.success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
    .alert-gh.error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }

    /* ─── FORMS ──────────────────────────────────────────────────── */
    .form-control-gh {
      width: 100%; padding: 12px 16px; border: 2px solid var(--beige-mid);
      border-radius: 12px; font-family: 'Lato', sans-serif; font-size: 0.95rem;
      color: var(--text); background: #fff; transition: border-color 0.2s;
      outline: none;
    }
    .form-control-gh:focus { border-color: var(--accent); }
    .form-label-gh { display: block; font-weight: 700; font-size: 0.85rem;
      letter-spacing: 0.08em; text-transform: uppercase; color: var(--text-soft); margin-bottom: 6px; }

    /* ─── SCROLLING STRIP ─────────────────────────────────────────── */
    .strip {
      background: var(--brown-dark); color: rgba(255,255,255,0.8);
      padding: 14px 0; overflow: hidden; white-space: nowrap;
    }
    .strip-inner {
      display: inline-flex; gap: 60px;
      animation: scroll 22s linear infinite;
      font-size: 0.8rem; font-weight: 700; letter-spacing: 0.14em; text-transform: uppercase;
    }
    .strip-inner span { color: var(--beige-warm); }
    @keyframes scroll { to { transform: translateX(-50%); } }

    /* ─── FOOTER ──────────────────────────────────────────────────── */
    footer.main-footer {
      background: var(--brown-dark);
      display: flex; align-items: center; justify-content: space-between;
      padding: 24px 60px; flex-wrap: wrap; gap: 16px;
    }
    .footer-logo { font-family: 'Playfair Display', serif; font-size: 1.4rem;
      font-weight: 700; color: #fff; text-decoration: none; }
    .footer-logo span { color: var(--beige-warm); font-style: italic; }
    .footer-copy { font-size: 0.8rem; color: rgba(255,255,255,0.5); }
    .footer-links { display: flex; gap: 28px; list-style: none; }
    .footer-links a { color: rgba(255,255,255,0.5); text-decoration: none;
      font-size: 0.8rem; font-weight: 700; letter-spacing: 0.1em;
      text-transform: uppercase; transition: color 0.2s; }
    .footer-links a:hover { color: var(--beige-warm); }

    /* ─── REVEAL ANIMATIONS ──────────────────────────────────────── */
    .reveal { opacity: 0; transform: translateY(28px);
      transition: opacity 0.6s ease, transform 0.6s ease; }
    .reveal.visible { opacity: 1; transform: none; }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(28px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* ─── RESPONSIVE ─────────────────────────────────────────────── */
    @media (max-width: 768px) {
      nav.main-nav { padding: 16px 20px; }
      .nav-links { display: none; }
      footer.main-footer { padding: 20px; flex-direction: column; align-items: flex-start; }
    }
  </style>

  <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<!-- NAV -->
<nav class="main-nav">
  <a href="<?php echo e(route('home')); ?>" class="nav-logo">GH <span>Delights</span></a>
  <ul class="nav-links">
    <li><a href="<?php echo e(route('home')); ?>#menu">Menu</a></li>
    <li><a href="<?php echo e(route('home')); ?>#about">Our Story</a></li>
    <li><a href="<?php echo e(route('home')); ?>#reviews">Reviews</a></li>
    <?php if(auth()->guard()->check()): ?>
      <li>
        <a href="<?php echo e(route('cart')); ?>">
          🛒 Cart
          <?php $cartCount = count(session('cart', [])) ?>
          <?php if($cartCount > 0): ?>
            <span class="cart-count"><?php echo e($cartCount); ?></span>
          <?php endif; ?>
        </a>
      </li>
      <li>
        <a href="<?php echo e(route('profile.edit')); ?>">👤 <?php echo e(Auth::user()->name); ?></a>
      </li>
      <?php if(Auth::user()->isAdmin()): ?>
        <li><a href="<?php echo e(route('admin.dashboard')); ?>" class="nav-cta">Admin</a></li>
      <?php endif; ?>
      <li>
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline">
          <?php echo csrf_field(); ?>
          <button type="submit" style="background:none;border:none;cursor:pointer;font:inherit;color:var(--text-soft);font-weight:700;font-size:0.88rem;letter-spacing:0.12em;text-transform:uppercase;">Logout</button>
        </form>
      </li>
    <?php else: ?>
      <li><a href="<?php echo e(route('login')); ?>">Login</a></li>
      <li><a href="<?php echo e(route('register')); ?>" class="nav-cta">Sign Up</a></li>
    <?php endif; ?>
  </ul>
</nav>

<main>
  <!-- Flash Messages -->
  <?php if(session('success')): ?>
    <div style="position:fixed;top:90px;right:20px;z-index:9999;max-width:400px">
      <div class="alert-gh success">✓ <?php echo e(session('success')); ?></div>
    </div>
  <?php endif; ?>
  <?php if(session('error')): ?>
    <div style="position:fixed;top:90px;right:20px;z-index:9999;max-width:400px">
      <div class="alert-gh error">⚠ <?php echo e(session('error')); ?></div>
    </div>
  <?php endif; ?>

  <?php echo $__env->yieldContent('content'); ?>
</main>

<!-- FOOTER -->
<footer class="main-footer">
  <a href="<?php echo e(route('home')); ?>" class="footer-logo">GH <span>Delights</span></a>
  <p class="footer-copy">© <?php echo e(date('Y')); ?> GH Delights · Made with 🤍 in the Philippines</p>
  <ul class="footer-links">
    <li><a href="<?php echo e(route('home')); ?>#menu">Menu</a></li>
    <li><a href="<?php echo e(route('home')); ?>#about">About</a></li>
    <li><a href="<?php echo e(route('home')); ?>#reviews">Reviews</a></li>
  </ul>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
  // Scroll reveal
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('visible'), i * 80);
        observer.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  // Auto-dismiss flash messages
  setTimeout(() => {
    document.querySelectorAll('.alert-gh').forEach(a => a.parentElement?.remove());
  }, 4000);
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Admin\gh-delights\resources\views/layouts/app.blade.php ENDPATH**/ ?>