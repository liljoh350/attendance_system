<?php
require_once '../config/db.php';
$condition = $_GET['condition'] ?? '';
$search    = $_GET['search'] ?? '';
$where     = "WHERE status='active'";
$params    = [];
if($condition && in_array($condition,['new','used','refurbished'])) { $where .= " AND condition_type=?"; $params[] = $condition; }
if($search) { $where .= " AND (name LIKE ? OR brand LIKE ? OR specs LIKE ?)"; $s="%$search%"; $params=array_merge($params,[$s,$s,$s]); }
$stmt = $pdo->prepare("SELECT * FROM products $where ORDER BY featured DESC, created_at DESC");
$stmt->execute($params);
$products = $stmt->fetchAll();
$total_new  = $pdo->query("SELECT COUNT(*) FROM products WHERE condition_type='new' AND status='active'")->fetchColumn();
$total_used = $pdo->query("SELECT COUNT(*) FROM products WHERE condition_type='used' AND status='active'")->fetchColumn();
$total_ref  = $pdo->query("SELECT COUNT(*) FROM products WHERE condition_type='refurbished' AND status='active'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products | PhoneShop</title>
  <link rel="stylesheet" href="/phoneshop2/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="/phoneshop2/assets/css/icons.css">
  <style>
    :root{--primary:#0061f2;--dark:#012970;--orange:#ff6b00;}
    body{font-family:'Segoe UI',sans-serif;color:#444;}
    a{text-decoration:none;}
    .navbar{background:#fff;box-shadow:0 2px 20px rgba(1,41,112,.1);padding:14px 0;}
    .navbar-brand{font-weight:800;font-size:1.5rem;color:var(--dark);}
    .navbar-brand span{color:var(--orange);}
    .nav-link{font-weight:600;color:#444;transition:.3s;}
    .nav-link:hover,.nav-link.active{color:var(--primary);}
    .page-hero{background:linear-gradient(135deg,rgba(0,97,242,.06),rgba(255,107,0,.04));padding:50px 0 30px;}
    .phone-card{border:none;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,.07);transition:.3s;overflow:hidden;}
    .phone-card:hover{transform:translateY(-6px);box-shadow:0 12px 35px rgba(0,97,242,.15);}
    .badge-pos{position:absolute;top:12px;left:12px;}
    .price-tag{font-size:1.3rem;font-weight:800;color:var(--primary);}
    .price-old{text-decoration:line-through;color:#aaa;font-size:.85rem;}
    footer{background:#1a1a2e;color:#ccc;padding:30px 0;}
    footer .footer-brand{font-weight:800;color:#fff;}
    footer .footer-brand span{color:var(--orange);}
    footer a{color:#ccc;} footer a:hover{color:var(--primary);}
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="/phoneshop2/index.php"><i class="fa-solid fa-mobile-screen-button text-primary me-2"></i>Phone<span>Shop</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link" href="/phoneshop2/index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="/phoneshop2/pages/products.php">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="/phoneshop2/pages/contact.php">Contact</a></li>
        <li class="nav-item ms-lg-2"><a href="/phoneshop2/admin/login.php" class="btn btn-outline-primary rounded-pill px-4">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="page-hero">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/phoneshop2/index.php" class="text-primary">Home</a></li><li class="breadcrumb-item active">Products</li></ol></nav>
    <h1 class="fw-bold" style="color:var(--dark);">Our <span class="text-primary">Products</span></h1>
    <p class="text-muted mb-0"><?= count($products) ?> phone<?= count($products)!=1?'s':'' ?> available<?= $condition?" — ".ucfirst($condition):'' ?><?= $search?" matching \"$search\"":'' ?></p>
  </div>
</section>

<section class="py-4">
  <div class="container">
    <!-- Search & Filter -->
    <div class="row g-3 align-items-center mb-4">
      <div class="col-md-5">
        <form method="GET" class="d-flex gap-2">
          <?php if($condition): ?><input type="hidden" name="condition" value="<?= htmlspecialchars($condition) ?>"><?php endif; ?>
          <input type="text" name="search" class="form-control rounded-pill" placeholder="Search phones..." value="<?= htmlspecialchars($search) ?>">
          <button type="submit" class="btn btn-primary rounded-pill px-3"><i class="fa-solid fa-search"></i></button>
          <?php if($search||$condition): ?><a href="/phoneshop2/pages/products.php" class="btn btn-outline-secondary rounded-pill px-3" title="Clear"><i class="fa-solid fa-xmark"></i></a><?php endif; ?>
        </form>
      </div>
      <div class="col-md-7">
        <div class="d-flex flex-wrap gap-2 justify-content-md-end">
          <a href="/phoneshop2/pages/products.php<?= $search?"?search=".urlencode($search):'' ?>" class="btn btn-sm rounded-pill <?= !$condition?'btn-dark':'btn-outline-dark' ?>">All (<?= $total_new+$total_used+$total_ref ?>)</a>
          <a href="/phoneshop2/pages/products.php?condition=new<?= $search?"&search=".urlencode($search):'' ?>" class="btn btn-sm rounded-pill <?= $condition==='new'?'btn-primary':'btn-outline-primary' ?>"><i class="fa-solid fa-box me-1"></i>New (<?= $total_new ?>)</a>
          <a href="/phoneshop2/pages/products.php?condition=used<?= $search?"&search=".urlencode($search):'' ?>" class="btn btn-sm rounded-pill <?= $condition==='used'?'btn-success':'btn-outline-success' ?>"><i class="fa-solid fa-mobile-screen-button me-1"></i>Used (<?= $total_used ?>)</a>
          <a href="/phoneshop2/pages/products.php?condition=refurbished<?= $search?"&search=".urlencode($search):'' ?>" class="btn btn-sm rounded-pill <?= $condition==='refurbished'?'btn-warning text-dark':'btn-outline-warning' ?>"><i class="fa-solid fa-wrench me-1"></i>Refurbished (<?= $total_ref ?>)</a>
        </div>
      </div>
    </div>

    <?php if(empty($products)): ?>
    <div class="text-center py-5">
      <i class="fa-solid fa-box-open fa-4x text-muted mb-3 d-block"></i>
      <h5 class="text-muted">No phones found</h5>
      <p class="text-muted small">Try different search terms or clear the filter.</p>
      <a href="/phoneshop2/pages/products.php" class="btn btn-primary rounded-pill mt-2">View All Phones</a>
    </div>
    <?php else: ?>
    <div class="row g-4">
      <?php foreach($products as $p): ?>
      <div class="col-lg-4 col-md-6">
        <div class="card phone-card h-100 position-relative">
          <?php if(!empty($p['image']) && file_exists(__DIR__.'/../assets/img/products/'.$p['image'])): ?><img src="/phoneshop2/assets/img/products/<?= htmlspecialchars($p['image']) ?>" style="width:100%;height:190px;object-fit:cover;" alt="<?= htmlspecialchars($p['name']) ?>"><?php else: ?><div class="bg-light text-center d-flex align-items-center justify-content-center" style="height:190px;font-size:4.5rem;">📱</div><?php endif; ?>
          <span class="badge <?= $p['condition_type']==='new'?'bg-primary':($p['condition_type']==='used'?'bg-success':'bg-warning text-dark') ?> badge-pos"><?= ucfirst($p['condition_type']) ?></span>
          <?php if($p['original_price'] > $p['price'] && $p['original_price'] > 0): ?>
          <span class="badge bg-danger position-absolute top-0 end-0 m-2">-<?= round(($p['original_price']-$p['price'])/$p['original_price']*100) ?>%</span>
          <?php endif; ?>
          <?php if($p['featured']): ?><span class="badge bg-warning text-dark position-absolute" style="top:12px;right:12px;">⭐ Featured</span><?php endif; ?>
          <div class="card-body d-flex flex-column">
            <h6 class="fw-bold mb-1"><?= htmlspecialchars($p['name']) ?></h6>
            <?php if($p['brand']): ?><p class="text-muted small mb-1"><i class="fa-solid fa-tag me-1"></i><?= htmlspecialchars($p['brand']) ?></p><?php endif; ?>
            <p class="text-muted small flex-grow-1 mb-2"><?= htmlspecialchars(substr($p['specs']??'',0,80)) ?><?= strlen($p['specs']??'')>80?'...':'' ?></p>
            <div class="d-flex align-items-center justify-content-between mt-auto">
              <div>
                <div class="price-tag">FCFA <?= number_format($p['price'],0) ?></div>
                <?php if($p['original_price']>$p['price']): ?><span class="price-old">FCFA <?= number_format($p['original_price'],0) ?></span><?php endif; ?>
              </div>
              <span class="badge <?= $p['stock']>0?'bg-light text-dark border':'bg-danger' ?>"><?= $p['stock']>0?"Stock: ".$p['stock']:'Out of stock' ?></span>
            </div>
          </div>
          <div class="card-footer bg-transparent border-0 pb-3 pt-0">
            <?php if($p['stock']>0): ?>
            <a href="/phoneshop2/pages/contact.php?product=<?= urlencode($p['name']) ?>" class="btn btn-primary w-100 rounded-pill"><i class="fa-solid fa-cart-shopping me-2"></i>Order Now</a>
            <?php else: ?>
            <button class="btn btn-secondary w-100 rounded-pill" disabled><i class="fa-solid fa-ban me-2"></i>Out of Stock</button>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<div class="bg-primary text-white text-center py-4 mt-5">
  <h5 class="mb-2">Didn't find what you're looking for?</h5>
  <a href="/phoneshop2/pages/contact.php" class="btn btn-light rounded-pill px-4 fw-bold">Contact Us — We'll Find It For You</a>
</div>

<footer class="mt-0">
  <div class="container text-center py-3">
    <div class="footer-brand mb-1"><i class="fa-solid fa-mobile-screen-button me-2 text-primary"></i>Phone<span>Shop</span></div>
    <div class="mb-2"><a href="#" class="me-3"><i class="fab fa-facebook fa-lg"></i></a><a href="#" class="me-3"><i class="fab fa-whatsapp fa-lg"></i></a><a href="#"><i class="fab fa-instagram fa-lg"></i></a></div>
    <p class="small mb-0">&copy; <?= date('Y') ?> PhoneShop. All rights reserved.</p>
  </div>
</footer>
<script src="/phoneshop2/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
