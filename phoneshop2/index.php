<?php
require_once 'config/db.php';
$total_products  = $pdo->query("SELECT COUNT(*) FROM products WHERE status='active'")->fetchColumn();
$total_new       = $pdo->query("SELECT COUNT(*) FROM products WHERE condition_type='new' AND status='active'")->fetchColumn();
$total_used      = $pdo->query("SELECT COUNT(*) FROM products WHERE condition_type='used' AND status='active'")->fetchColumn();
$total_messages  = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$featured = $pdo->query("SELECT * FROM products WHERE featured=1 AND status='active' LIMIT 3")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PhoneShop | Best Deals on Phones</title>
  <link rel="stylesheet" href="/phoneshop2/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="/phoneshop2/assets/css/icons.css">
  <style>
    :root{--primary:#0061f2;--dark:#012970;--orange:#ff6b00;}
    body{font-family:'Segoe UI',sans-serif;color:#444;overflow-x:hidden;}
    a{text-decoration:none;}
    .navbar{background:#fff;box-shadow:0 2px 20px rgba(1,41,112,.1);padding:14px 0;}
    .navbar-brand{font-weight:800;font-size:1.5rem;color:var(--dark);}
    .navbar-brand span{color:var(--orange);}
    .nav-link{font-weight:600;color:#444;transition:.3s;}
    .nav-link:hover,.nav-link.active{color:var(--primary);}
    .hero{padding:90px 0 60px;background:linear-gradient(135deg,rgba(0,97,242,.06),rgba(255,107,0,.04));}
    .hero h1{font-size:3rem;font-weight:800;color:var(--dark);line-height:1.2;}
    .phone-card{border:none;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,.07);transition:.3s;overflow:hidden;}
    .phone-card:hover{transform:translateY(-6px);box-shadow:0 12px 35px rgba(0,97,242,.15);}
    .badge-pos{position:absolute;top:12px;left:12px;}
    .price-tag{font-size:1.4rem;font-weight:800;color:var(--primary);}
    .price-old{text-decoration:line-through;color:#aaa;font-size:.9rem;}
    .cat-card{border:none;border-radius:16px;padding:30px 20px;text-align:center;transition:.3s;}
    .cat-card:hover{transform:translateY(-5px);}
    .cat-icon{width:70px;height:70px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 15px;}
    .stat-card{border:none;border-radius:16px;padding:30px;text-align:center;box-shadow:0 4px 20px rgba(0,0,0,.06);}
    .stat-num{font-size:2.5rem;font-weight:800;}
    .feature-box{border:none;border-radius:16px;padding:28px;box-shadow:0 4px 20px rgba(0,0,0,.05);transition:.3s;}
    .feature-box:hover{transform:translateY(-4px);box-shadow:0 10px 30px rgba(0,97,242,.1);}
    .feature-icon{width:60px;height:60px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;margin-bottom:15px;}
    .cta-section{background:linear-gradient(135deg,var(--dark),var(--primary));color:#fff;padding:70px 20px;text-align:center;}
    footer{background:#1a1a2e;color:#ccc;padding:50px 0 20px;}
    footer .footer-brand{font-weight:800;font-size:1.4rem;color:#fff;}
    footer .footer-brand span{color:var(--orange);}
    footer a{color:#ccc;transition:.3s;}
    footer a:hover{color:var(--primary);}
    footer hr{border-color:#333;}
    @media(max-width:768px){.hero h1{font-size:2rem;}.hero{padding:70px 0 40px;}}
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="/phoneshop2/index.php"><i class="fa-solid fa-mobile-screen-button text-primary me-2"></i>Phone<span>Shop</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link active" href="/phoneshop2/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/phoneshop2/pages/products.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="/phoneshop2/pages/contact.php">Contact</a></li>
        <li class="nav-item ms-lg-2"><a href="/phoneshop2/admin/login.php" class="btn btn-outline-primary rounded-pill px-4">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="hero">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="badge bg-warning text-dark fs-6 mb-3 px-3 py-2 rounded-pill"><i class="fa-solid fa-fire me-1"></i>Best Deals on Phones</span>
        <h1>Find Your <span class="text-primary">Perfect</span> Phone Today</h1>
        <p class="mt-3 mb-4 text-muted">Shop new, used, and refurbished smartphones at unbeatable prices. All phones tested &amp; verified with quality guarantee.</p>
        <div class="d-flex flex-wrap gap-3">
          <a href="/phoneshop2/pages/products.php" class="btn btn-primary btn-lg rounded-pill px-5">Browse Phones <i class="fa-solid fa-arrow-right ms-2"></i></a>
          <a href="/phoneshop2/pages/contact.php" class="btn btn-outline-secondary btn-lg rounded-pill px-4">Book Appointment</a>
        </div>
        <div class="row mt-4 g-3 text-center">
          <div class="col-4"><h4 class="fw-bold text-primary mb-0"><?= $total_products ?>+</h4><small class="text-muted">In Stock</small></div>
          <div class="col-4 border-start border-end"><h4 class="fw-bold text-success mb-0">2K+</h4><small class="text-muted">Customers</small></div>
          <div class="col-4"><h4 class="fw-bold text-warning mb-0">5 ★</h4><small class="text-muted">Rating</small></div>
        </div>
      </div>
      <div class="col-lg-6 text-center d-none d-lg-block">
        <div style="font-size:10rem;line-height:1;filter:drop-shadow(0 20px 40px rgba(0,97,242,.2));">📱</div>
      </div>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="text-center mb-5"><h2 class="fw-bold">Shop by Category</h2><p class="text-muted">Browse our wide selection</p></div>
    <div class="row g-4 justify-content-center">
      <div class="col-md-4"><a href="/phoneshop2/pages/products.php?condition=new" class="text-decoration-none"><div class="cat-card bg-primary bg-opacity-10 h-100"><div class="cat-icon bg-primary bg-opacity-15 text-primary">📦</div><h5 class="fw-bold text-dark">New Phones</h5><p class="text-muted small mb-2">Brand new, sealed in box</p><span class="badge bg-primary"><?= $total_new ?> Available</span></div></a></div>
      <div class="col-md-4"><a href="/phoneshop2/pages/products.php?condition=used" class="text-decoration-none"><div class="cat-card bg-success bg-opacity-10 h-100"><div class="cat-icon bg-success bg-opacity-15 text-success">📲</div><h5 class="fw-bold text-dark">Used Phones</h5><p class="text-muted small mb-2">Quality tested, great prices</p><span class="badge bg-success"><?= $total_used ?> Available</span></div></a></div>
      <div class="col-md-4"><a href="/phoneshop2/pages/products.php?condition=refurbished" class="text-decoration-none"><div class="cat-card bg-warning bg-opacity-10 h-100"><div class="cat-icon bg-warning bg-opacity-15 text-warning">🔧</div><h5 class="fw-bold text-dark">Refurbished</h5><p class="text-muted small mb-2">Restored, with warranty</p><span class="badge bg-warning text-dark">With Warranty</span></div></a></div>
    </div>
  </div>
</section>

<section class="py-5 bg-light">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div><h2 class="fw-bold mb-1">Featured Phones</h2><p class="text-muted mb-0">Hand-picked top deals</p></div>
      <a href="/phoneshop2/pages/products.php" class="btn btn-outline-primary rounded-pill px-4">View All</a>
    </div>
    <div class="row g-4">
      <?php if(empty($featured)): ?>
      <div class="col-12 text-center py-5"><i class="fa-solid fa-box-open fa-3x text-muted mb-3 d-block"></i><p class="text-muted">No featured products yet.</p><a href="/phoneshop2/admin/login.php" class="btn btn-primary">Add Products</a></div>
      <?php else: foreach($featured as $p): ?>
      <div class="col-md-4">
        <div class="card phone-card h-100 position-relative">
          <?php if(!empty($p['image']) && file_exists(__DIR__.'/assets/img/products/'.$p['image'])): ?><img src="/phoneshop2/assets/img/products/<?= htmlspecialchars($p['image']) ?>" style="width:100%;height:180px;object-fit:cover;" alt="<?= htmlspecialchars($p['name']) ?>"><?php else: ?><div class="bg-light text-center d-flex align-items-center justify-content-center" style="height:180px;font-size:4.5rem;">📱</div><?php endif; ?>
          <span class="badge <?= $p['condition_type']==='new'?'bg-primary':($p['condition_type']==='used'?'bg-success':'bg-warning text-dark') ?> badge-pos"><?= ucfirst($p['condition_type']) ?></span>
          <div class="card-body">
            <h6 class="fw-bold mb-1"><?= htmlspecialchars($p['name']) ?></h6>
            <p class="text-muted small mb-2"><?= htmlspecialchars(substr($p['specs']??'',0,60)) ?><?= strlen($p['specs']??'')>60?'...':'' ?></p>
            <div class="d-flex align-items-center justify-content-between mt-3">
              <div><span class="price-tag">FCFA <?= number_format($p['price'],0) ?></span><?php if($p['original_price']>$p['price']): ?><span class="price-old ms-2">FCFA <?= number_format($p['original_price'],0) ?></span><?php endif; ?></div>
              <span class="badge bg-light text-dark border">Stock: <?= $p['stock'] ?></span>
            </div>
          </div>
          <div class="card-footer bg-transparent border-0 pb-3">
            <a href="/phoneshop2/pages/contact.php?product=<?= urlencode($p['name']) ?>" class="btn btn-primary w-100 rounded-pill"><i class="fa-solid fa-cart-shopping me-2"></i>Order Now</a>
          </div>
        </div>
      </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="text-center mb-5"><h2 class="fw-bold">Why Choose PhoneShop?</h2><p class="text-muted">We're committed to the best experience</p></div>
    <div class="row g-4">
      <div class="col-md-3 col-6"><div class="feature-box text-center h-100"><div class="feature-icon bg-primary bg-opacity-10 text-primary mx-auto"><i class="fa-solid fa-shield-halved"></i></div><h6 class="fw-bold">Quality Tested</h6><p class="text-muted small mb-0">30-point inspection on every phone</p></div></div>
      <div class="col-md-3 col-6"><div class="feature-box text-center h-100"><div class="feature-icon bg-success bg-opacity-10 text-success mx-auto"><i class="fa-solid fa-truck-fast"></i></div><h6 class="fw-bold">Fast Delivery</h6><p class="text-muted small mb-0">Same-day delivery in the city</p></div></div>
      <div class="col-md-3 col-6"><div class="feature-box text-center h-100"><div class="feature-icon bg-warning bg-opacity-10 text-warning mx-auto"><i class="fa-solid fa-rotate-left"></i></div><h6 class="fw-bold">Easy Returns</h6><p class="text-muted small mb-0">7-day return policy</p></div></div>
      <div class="col-md-3 col-6"><div class="feature-box text-center h-100"><div class="feature-icon bg-info bg-opacity-10 text-info mx-auto"><i class="fa-solid fa-headset"></i></div><h6 class="fw-bold">24/7 Support</h6><p class="text-muted small mb-0">Always here to help you</p></div></div>
    </div>
  </div>
</section>

<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5"><h2 class="fw-bold">Our Numbers</h2><p class="text-muted">Trusted by customers everywhere</p></div>
    <div class="row g-4 justify-content-center">
      <div class="col-md-3 col-6"><div class="stat-card bg-white"><i class="fa-solid fa-mobile-screen-button fa-2x text-primary mb-3"></i><div class="stat-num text-primary"><?= $total_products ?>+</div><p class="text-muted mb-0">Phones in Stock</p></div></div>
      <div class="col-md-3 col-6"><div class="stat-card bg-white"><i class="fa-solid fa-users fa-2x text-success mb-3"></i><div class="stat-num text-success">2K+</div><p class="text-muted mb-0">Happy Customers</p></div></div>
      <div class="col-md-3 col-6"><div class="stat-card bg-white"><i class="fa-solid fa-star fa-2x text-warning mb-3"></i><div class="stat-num text-warning">5 ★</div><p class="text-muted mb-0">Avg Rating</p></div></div>
      <div class="col-md-3 col-6"><div class="stat-card bg-white"><i class="fa-solid fa-envelope fa-2x text-info mb-3"></i><div class="stat-num text-info"><?= $total_messages ?></div><p class="text-muted mb-0">Inquiries Handled</p></div></div>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="text-center mb-5"><h2 class="fw-bold">How to Order</h2><p class="text-muted">Simple 3-step process</p></div>
    <div class="row g-4 text-center">
      <div class="col-md-4"><div class="card border-0 shadow-sm p-4 rounded-4 h-100"><div class="d-flex justify-content-center mb-3"><span class="badge bg-primary rounded-circle p-2 px-3 fs-6">1</span></div><div class="mb-3" style="font-size:2.5rem;">🔍</div><h5 class="fw-bold">Browse</h5><p class="text-muted small">Find the phone that fits your budget and needs.</p></div></div>
      <div class="col-md-4"><div class="card border-0 shadow-sm p-4 rounded-4 h-100"><div class="d-flex justify-content-center mb-3"><span class="badge bg-primary rounded-circle p-2 px-3 fs-6">2</span></div><div class="mb-3" style="font-size:2.5rem;">📝</div><h5 class="fw-bold">Book</h5><p class="text-muted small">Fill in the contact form or book an appointment.</p></div></div>
      <div class="col-md-4"><div class="card border-0 shadow-sm p-4 rounded-4 h-100"><div class="d-flex justify-content-center mb-3"><span class="badge bg-primary rounded-circle p-2 px-3 fs-6">3</span></div><div class="mb-3" style="font-size:2.5rem;">📦</div><h5 class="fw-bold">Receive</h5><p class="text-muted small">Get your phone delivered or pick it up in-store.</p></div></div>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <h2 class="fw-bold mb-3">Ready to Get Your Next Phone?</h2>
    <p class="mb-4 opacity-75">Browse hundreds of phones or book an appointment today.</p>
    <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
      <a href="/phoneshop2/pages/products.php" class="btn btn-light btn-lg rounded-pill px-5 fw-bold"><i class="fa-solid fa-mobile-screen-button me-2"></i>Browse Phones</a>
      <a href="/phoneshop2/pages/contact.php" class="btn btn-outline-light btn-lg rounded-pill px-5 fw-bold"><i class="fa-solid fa-calendar-check me-2"></i>Book Appointment</a>
    </div>
  </div>
</section>

<footer>
  <div class="container">
    <div class="row g-4 mb-4">
      <div class="col-md-4"><div class="footer-brand mb-2"><i class="fa-solid fa-mobile-screen-button me-2 text-primary"></i>Phone<span>Shop</span></div><p class="small">Your trusted destination for new, used and refurbished smartphones at the best prices.</p></div>
      <div class="col-md-2 offset-md-1"><h6 class="text-white fw-bold mb-3">Quick Links</h6><ul class="list-unstyled small"><li class="mb-2"><a href="/phoneshop2/index.php">Home</a></li><li class="mb-2"><a href="/phoneshop2/pages/products.php">Products</a></li><li class="mb-2"><a href="/phoneshop2/pages/contact.php">Contact</a></li></ul></div>
      <div class="col-md-2"><h6 class="text-white fw-bold mb-3">Categories</h6><ul class="list-unstyled small"><li class="mb-2"><a href="/phoneshop2/pages/products.php?condition=new">New Phones</a></li><li class="mb-2"><a href="/phoneshop2/pages/products.php?condition=used">Used Phones</a></li><li class="mb-2"><a href="/phoneshop2/pages/products.php?condition=refurbished">Refurbished</a></li></ul></div>
      <div class="col-md-3"><h6 class="text-white fw-bold mb-3">Contact Us</h6><p class="small"><i class="fa-solid fa-phone me-2 text-primary"></i>+237 672 036 343</p><p class="small"><i class="fa-solid fa-envelope me-2 text-primary"></i>shop@phoneshop.com</p><div class="mt-3"><a href="#" class="me-3 fs-5"><i class="fab fa-facebook"></i></a><a href="#" class="me-3 fs-5"><i class="fab fa-whatsapp"></i></a><a href="#" class="fs-5"><i class="fab fa-instagram"></i></a></div></div>
    </div>
    <hr>
    <p class="text-center small mb-0">&copy; <?= date('Y') ?> PhoneShop. All rights reserved.</p>
  </div>
</footer>
<script src="/phoneshop2/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
