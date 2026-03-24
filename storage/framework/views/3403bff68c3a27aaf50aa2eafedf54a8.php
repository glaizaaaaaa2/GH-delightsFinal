<?php $__env->startSection('title', 'GH Delights'); ?>

<?php $__env->startPush('styles'); ?>
<style>
  /* ─── HERO ─────────────────────────────────── */
  .hero {
    min-height: 100vh;
    display: flex; align-items: center; justify-content: center;
    background: linear-gradient(135deg, #fde8e8 0%, #fdf0e8 35%, #fdf6ee 65%, #fde8f0 100%);
    padding: 120px 60px 80px;
    position: relative; overflow: hidden;
  }
  .hero::before {
    content:''; position: absolute; top: -120px; right: -120px;
    width: 520px; height: 520px; border-radius: 50%;
    background: radial-gradient(circle, #f5c6c620 0%, transparent 70%);
    pointer-events: none;
  }
  .hero::after {
    content:''; position: absolute; bottom: -80px; left: -80px;
    width: 380px; height: 380px; border-radius: 50%;
    background: radial-gradient(circle, #e8c99a30 0%, transparent 70%);
    pointer-events: none;
  }
  .hero-inner { display: flex; align-items: center; gap: 80px; max-width: 1100px; width: 100%; }
  .hero-content { max-width: 580px; animation: fadeUp 0.9s ease both; }
  .hero-eyebrow {
    display: inline-flex; align-items: center; gap: 10px;
    font-size: 0.78rem; font-weight: 700; letter-spacing: 0.2em;
    text-transform: uppercase; color: var(--accent); margin-bottom: 20px;
  }
  .hero-eyebrow::before, .hero-eyebrow::after {
    content:''; display:block; height:1px; width:32px; background: var(--accent); opacity:0.6;
  }
  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.8rem, 5vw, 4.4rem); line-height: 1.12;
    color: var(--brown-dark); margin-bottom: 24px;
  }
  .hero h1 em { font-style: italic; color: var(--accent); }
  .hero-desc { font-size: 1.05rem; line-height: 1.8; color: var(--text-soft); max-width: 440px; margin-bottom: 40px; }
  .hero-btns { display: flex; gap: 16px; flex-wrap: wrap; }

  .hero-image-col {
    flex: 0 0 460px; display: flex; align-items: center; justify-content: center;
    position: relative; animation: fadeUp 0.9s 0.15s ease both;
  }
  .hero-circle {
    width: 400px; height: 400px; border-radius: 50%;
    background: linear-gradient(135deg, #fde8e8, #fdf0e8, #f5e6d0);
    display: flex; align-items: center; justify-content: center;
    font-size: 8rem;
    box-shadow: 0 20px 60px rgba(232,160,160,0.25), inset 0 -8px 24px rgba(232,160,160,0.15);
    position: relative;
  }
  .hero-circle::after { content: '✦'; position: absolute; top: 20px; right: 20px; font-size: 1.2rem; color: var(--pink-deep); opacity: 0.7; }
  .hero-badge {
    position: absolute; bottom: 30px; right: -10px;
    background: var(--brown-dark); color: #fff; border-radius: 16px;
    padding: 12px 18px; text-align: center;
    font-size: 0.75rem; font-weight: 700; letter-spacing: 0.05em; line-height: 1.4;
    box-shadow: 0 8px 24px rgba(74,44,20,0.22);
  }
  .hero-badge strong { display:block; font-size: 1.3rem; letter-spacing: 0; }

  /* ─── PRODUCTS ─────────────────────────────── */
  .products-section { padding: 100px 60px; background: var(--beige-light); }
  .products-header { text-align: center; margin-bottom: 60px; }
  .products-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 28px; max-width: 1100px; margin: 0 auto;
  }

  /* ─── SEARCH/FILTER BAR ──────────────────── */
  .search-bar-section {
    background: #fff; padding: 30px 60px;
    border-bottom: 1px solid var(--beige-mid); text-align: center;
  }
  .search-form { display: flex; gap: 12px; max-width: 900px; margin: 0 auto; flex-wrap: wrap; justify-content: center; }
  .search-form input, .search-form select {
    padding: 12px 16px; border: 2px solid var(--beige-mid); border-radius: 12px;
    font-family: inherit; font-size: 0.9rem; outline: none; flex: 1; min-width: 140px;
  }
  .search-form input:focus, .search-form select:focus { border-color: var(--accent); }

  /* ─── ABOUT ─────────────────────────────── */
  .about-section { padding: 100px 60px; }
  .about-inner { display: flex; align-items: center; gap: 80px; max-width: 1100px; margin: 0 auto; }
  .about-visual { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; flex: 0 0 320px; }
  .about-box {
    background: linear-gradient(135deg, var(--pink-light), var(--beige-mid));
    border-radius: 20px; padding: 32px; text-align: center; font-size: 3rem;
    box-shadow: 0 4px 20px rgba(74,44,20,0.08);
  }
  .about-text { flex: 1; }
  .about-text .section-sub { margin-bottom: 28px; font-size: 1rem; line-height: 1.8; color: var(--text-soft); }
  .about-stats { display: flex; gap: 40px; margin-top: 36px; }
  .stat strong { display: block; font-family: 'Playfair Display', serif; font-size: 1.8rem; color: var(--brown-dark); }
  .stat span { font-size: 0.82rem; color: var(--text-soft); text-transform: uppercase; letter-spacing: 0.1em; }

  /* ─── TESTIMONIALS ──────────────────────── */
  .testimonials-section {
    background: var(--brown-dark); padding: 100px 60px; text-align: center;
  }
  .testimonials-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 28px; max-width: 1100px; margin: 0 auto;
  }
  .testimonial-card {
    background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);
    border-radius: 20px; padding: 32px; text-align: left;
    transition: transform 0.3s, background 0.3s;
  }
  .testimonial-card:hover { transform: translateY(-4px); background: rgba(255,255,255,0.12); }
  .stars { color: var(--beige-warm); font-size: 1.1rem; margin-bottom: 16px; }
  .testimonial-text { color: rgba(255,255,255,0.8); line-height: 1.7; font-size: 0.95rem; margin-bottom: 24px; }
  .testimonial-author { display: flex; align-items: center; gap: 14px; }
  .author-avatar {
    width: 46px; height: 46px; border-radius: 50%; display: flex;
    align-items: center; justify-content: center; font-size: 1.4rem;
  }
  .av1 { background: linear-gradient(135deg, var(--pink-mid), var(--beige-warm)); }
  .av2 { background: linear-gradient(135deg, #c3dafe, #a5b4fc); }
  .av3 { background: linear-gradient(135deg, #bbf7d0, var(--beige-warm)); }
  .author-name { color: #fff; font-weight: 700; font-size: 0.95rem; }
  .author-role { color: rgba(255,255,255,0.5); font-size: 0.8rem; }

  @media (max-width: 900px) {
    .hero { padding: 100px 28px 60px; }
    .hero-inner { flex-direction: column; gap: 50px; text-align: center; }
    .hero-content { max-width: 100%; }
    .hero-btns { justify-content: center; }
    .hero-desc { margin: 0 auto 40px; }
    .hero-image-col { flex: none; }
    .hero-circle { width: 280px; height: 280px; font-size: 5.5rem; }
    .about-inner { flex-direction: column; }
    .about-visual { flex: none; width: 100%; max-width: 340px; margin: 0 auto; }
    .products-section, .about-section, .testimonials-section { padding: 70px 28px; }
    .search-bar-section { padding: 20px; }
  }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<!-- ─── HERO ─────────────────────────────────────────────── -->
<section class="hero" id="home">
  <div class="hero-inner">
    <div class="hero-content">
      <div class="hero-eyebrow">Freshly Baked Daily</div>
      <h1>Handcrafted with<br><em>Love & Flour</em></h1>
      <p class="hero-desc">
        Every pastry at GH Delights is made from scratch using the finest ingredients — because you deserve something truly special with every bite.
      </p>
      <div class="hero-btns">
        <a href="#menu" class="btn-primary-gh">Explore Our Menu</a>
        <a href="#about" class="btn-outline-gh">Our Story</a>
      </div>
    </div>
    <div class="hero-image-col">
      <div class="hero-circle">🥐</div>
      <div class="hero-badge">
        <strong>100%</strong>
        Homemade<br>& Fresh
      </div>
    </div>
  </div>
</section>

<!-- ─── SCROLLING STRIP ─────────────────────────────────── -->
<div class="strip">
  <div class="strip-inner">
    🥐 Croissants &nbsp;<span>✦</span>&nbsp; 🍰 Custom Cakes &nbsp;<span>✦</span>&nbsp; 🧁 Cupcakes &nbsp;<span>✦</span>&nbsp; 🍩 Donuts &nbsp;<span>✦</span>&nbsp; 🥖 Sourdough &nbsp;<span>✦</span>&nbsp; 🍪 Cookies &nbsp;<span>✦</span>&nbsp; 🎂 Birthday Cakes &nbsp;<span>✦</span>&nbsp;
    🥐 Croissants &nbsp;<span>✦</span>&nbsp; 🍰 Custom Cakes &nbsp;<span>✦</span>&nbsp; 🧁 Cupcakes &nbsp;<span>✦</span>&nbsp; 🍩 Donuts &nbsp;<span>✦</span>&nbsp; 🥖 Sourdough &nbsp;<span>✦</span>&nbsp; 🍪 Cookies &nbsp;<span>✦</span>&nbsp; 🎂 Birthday Cakes &nbsp;<span>✦</span>&nbsp;
  </div>
</div>

<!-- ─── SEARCH & FILTER (MP6 + MP8) ──────────────────────── -->
<div class="search-bar-section">
  <form action="<?php echo e(route('home')); ?>" method="GET" class="search-form">
    <input type="text" name="q" placeholder="🔍 Search pastries..." value="<?php echo e(request('q')); ?>"/>
    <select name="category">
      <option value="">All Categories</option>
      <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($cat->id); ?>" <?php echo e(request('category') == $cat->id ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <select name="brand">
      <option value="">All Brands</option>
      <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($brand); ?>" <?php echo e(request('brand') == $brand ? 'selected' : ''); ?>><?php echo e($brand); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <input type="number" name="min_price" placeholder="Min ₱" value="<?php echo e(request('min_price')); ?>" style="max-width:120px"/>
    <input type="number" name="max_price" placeholder="Max ₱" value="<?php echo e(request('max_price')); ?>" style="max-width:120px"/>
    <select name="type">
      <option value="">All Types</option>
      <option value="product" <?php echo e(request('type') == 'product' ? 'selected' : ''); ?>>Products</option>
      <option value="service" <?php echo e(request('type') == 'service' ? 'selected' : ''); ?>>Services</option>
    </select>
    <button type="submit" class="btn-primary-gh" style="padding:12px 24px;">Filter</button>
  </form>
</div>

<!-- ─── PRODUCTS / MENU (MP1 + MP6) ───────────────────────── -->
<section class="products-section" id="menu">
  <div class="products-header reveal">
    <p class="section-label">What We Bake</p>
    <h2 class="section-title">Our Signature Treats</h2>
    <p style="color:var(--text-soft);max-width:500px;margin:0 auto;">Every item is made fresh each morning. No freezers, no shortcuts — just pure pastry love.</p>
  </div>

  <div class="products-grid">
    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="product-card reveal">
        <?php if($product->primary_photo): ?>
          <img src="<?php echo e(asset('storage/' . $product->primary_photo)); ?>" alt="<?php echo e($product->name); ?>"
            style="width:100%;height:160px;object-fit:cover;border-radius:14px;margin-bottom:16px;"/>
        <?php else: ?>
          <span class="product-emoji">🥐</span>
        <?php endif; ?>

        <?php if($product->is_featured): ?>
          <div class="product-tag">Featured</div>
        <?php endif; ?>

        <div class="product-name"><?php echo e($product->name); ?></div>
        <p class="product-desc"><?php echo e(Str::limit($product->description, 80)); ?></p>

        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:12px;">
          <div class="product-price">₱<?php echo e(number_format($product->price, 2)); ?></div>
          <div style="color:var(--beige-warm);font-size:0.85rem;">
            ★ <?php echo e($product->averageRating() ?: '—'); ?>

          </div>
        </div>

        <div style="display:flex;gap:8px;margin-top:16px;">
          <a href="<?php echo e(route('products.show', $product->slug)); ?>" class="btn-outline-gh" style="flex:1;text-align:center;padding:10px;">View</a>
          <?php if(auth()->guard()->check()): ?>
            <form method="POST" action="<?php echo e(route('cart.add', $product)); ?>" style="flex:1">
              <?php echo csrf_field(); ?>
              <input type="hidden" name="qty" value="1"/>
              <button type="submit" class="btn-primary-gh" style="width:100%;padding:10px;">Add to Cart</button>
            </form>
          <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="btn-primary-gh" style="flex:1;text-align:center;padding:10px;">Order</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--text-soft);">
        <div style="font-size:4rem;margin-bottom:16px;">🍞</div>
        <p>No products found. Try adjusting your filters.</p>
      </div>
    <?php endif; ?>
  </div>

  <!-- Pagination -->
  <div style="text-align:center;margin-top:40px;">
    <?php echo e($products->links()); ?>

  </div>
</section>

<!-- ─── ABOUT ─────────────────────────────────────────────── -->
<section class="about-section" id="about">
  <div class="about-inner">
    <div class="about-visual reveal">
      <div class="about-box">🧈</div>
      <div class="about-box">🫐</div>
      <div class="about-box">🍓</div>
      <div class="about-box">🍯</div>
    </div>
    <div class="about-text reveal">
      <p class="section-label">Our Story</p>
      <h2 class="section-title">Baked from the<br><em>Heart</em></h2>
      <p class="section-sub">
        GH Delights started in a small kitchen with a big dream — to share the warmth and joy of homemade pastries with everyone. Every recipe has been perfected over years of love, laughter, and lots of flour.
      </p>
      <a href="#menu" class="btn-primary-gh">See Our Menu</a>
      <div class="about-stats">
        <div class="stat"><strong>5+</strong><span>Years Baking</span></div>
        <div class="stat"><strong>200+</strong><span>Happy Clients</span></div>
        <div class="stat"><strong>30+</strong><span>Pastry Types</span></div>
      </div>
    </div>
  </div>
</section>

<!-- ─── TESTIMONIALS ──────────────────────────────────────── -->
<section class="testimonials-section" id="reviews">
  <p class="section-label reveal" style="justify-content:center;color:var(--beige-warm);">What They Say</p>
  <h2 class="section-title reveal" style="color:#fff;margin-bottom:48px;">Loved by Our Customers</h2>
  <div class="testimonials-grid">
    <div class="testimonial-card reveal">
      <div class="stars">★★★★★</div>
      <p class="testimonial-text">"The croissants are absolutely divine. I order every weekend and they never disappoint!"</p>
      <div class="testimonial-author">
        <div class="author-avatar av1">👩</div>
        <div><div class="author-name">Mia Santos</div><div class="author-role">Regular Customer</div></div>
      </div>
    </div>
    <div class="testimonial-card reveal">
      <div class="stars">★★★★★</div>
      <p class="testimonial-text">"Ordered a custom birthday cake — it was stunning and tasted even better than it looked!"</p>
      <div class="testimonial-author">
        <div class="author-avatar av2">👨</div>
        <div><div class="author-name">Carlo Reyes</div><div class="author-role">Birthday Party Organizer</div></div>
      </div>
    </div>
    <div class="testimonial-card reveal">
      <div class="stars">★★★★★</div>
      <p class="testimonial-text">"GH Delights is my go-to for office treats. Everyone always asks where I got them from!"</p>
      <div class="testimonial-author">
        <div class="author-avatar av3">👩</div>
        <div><div class="author-name">Trisha Lim</div><div class="author-role">Office Manager</div></div>
      </div>
    </div>
  </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Admin\gh-delights\resources\views/home/index.blade.php ENDPATH**/ ?>