<?php
require_once '../config/db.php';
requireAdmin();
// Handle delete/toggle
if(isset($_GET['delete'])){ $pdo->prepare("DELETE FROM products WHERE id=?")->execute([(int)$_GET['delete']]); header('Location: /phoneshop2/admin/products.php?msg=deleted'); exit(); }
if(isset($_GET['toggle'])){ $id=(int)$_GET['toggle']; $cur=$pdo->prepare("SELECT status FROM products WHERE id=?"); $cur->execute([$id]); $s=$cur->fetchColumn(); $pdo->prepare("UPDATE products SET status=? WHERE id=?")->execute([$s==='active'?'inactive':'active',$id]); header('Location: /phoneshop2/admin/products.php'); exit(); }

$products = $pdo->query("SELECT p.*,c.name as cat FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.created_at DESC")->fetchAll();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
$new_messages   = $pdo->query("SELECT COUNT(*) FROM contacts WHERE status='new'")->fetchColumn();
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products | Admin</title>
  <link rel="stylesheet" href="/phoneshop2/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="/phoneshop2/assets/css/icons.css">
  <style>
    :root{--primary:#0061f2;--dark:#012970;--orange:#ff6b00;}
    body{font-family:'Segoe UI',sans-serif;background:#f4f6fb;}
    .sidebar{width:240px;background:var(--dark);min-height:100vh;position:fixed;top:0;left:0;}
    .sidebar-brand{padding:20px;border-bottom:1px solid rgba(255,255,255,.1);}
    .brand{font-weight:800;font-size:1.3rem;color:#fff;} .brand span{color:var(--orange);}
    .sidebar-nav{padding:14px 10px;}
    .nav-link-side{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;color:rgba(255,255,255,.7);font-weight:600;font-size:.9rem;transition:.2s;margin-bottom:2px;}
    .nav-link-side:hover,.nav-link-side.active{background:rgba(255,255,255,.1);color:#fff;}
    .main-area{margin-left:240px;}
    .topbar{background:#fff;padding:14px 24px;box-shadow:0 2px 10px rgba(0,0,0,.06);display:flex;justify-content:space-between;align-items:center;}
    .content{padding:24px;}
    .table-card{border:none;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,.06);overflow:hidden;}
    @media(max-width:768px){.sidebar{display:none;}.main-area{margin-left:0;}}
  </style>
</head><body>
<div class="sidebar">
  <div class="sidebar-brand"><div class="brand"><i class="fa-solid fa-mobile-screen-button me-2 text-primary"></i>Phone<span>Shop</span></div><div class="text-white opacity-50 small mt-1">Admin Panel</div></div>
  <nav class="sidebar-nav">
    <a href="/phoneshop2/admin/dashboard.php" class="nav-link-side"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
    <a href="/phoneshop2/admin/products.php" class="nav-link-side active"><i class="fa-solid fa-mobile-screen-button me-2"></i>Products</a>
    <a href="/phoneshop2/admin/add_product.php" class="nav-link-side"><i class="fa-solid fa-plus me-2"></i>Add Product</a>
    <a href="/phoneshop2/admin/orders.php" class="nav-link-side"><i class="fa-solid fa-bag-shopping me-2"></i>Orders<?php if($pending_orders): ?> <span class="badge bg-warning text-dark ms-auto"><?= $pending_orders ?></span><?php endif; ?></a>
    <a href="/phoneshop2/admin/messages.php" class="nav-link-side"><i class="fa-solid fa-envelope me-2"></i>Messages<?php if($new_messages): ?> <span class="badge bg-danger ms-auto"><?= $new_messages ?></span><?php endif; ?></a>
    <hr style="border-color:rgba(255,255,255,.1);">
    <a href="/phoneshop2/index.php" class="nav-link-side" target="_blank"><i class="fa-solid fa-store me-2"></i>View Store</a>
    <a href="/phoneshop2/admin/logout.php" class="nav-link-side text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
  </nav>
</div>
<div class="main-area">
  <div class="topbar"><h5 class="mb-0 fw-bold" style="color:var(--dark);">Products</h5><a href="/phoneshop2/admin/add_product.php" class="btn btn-primary rounded-pill px-4"><i class="fa-solid fa-plus me-2"></i>Add Product</a></div>
  <div class="content">
    <?php if(isset($_GET['msg'])): ?><div class="alert alert-success rounded-3">✅ Product <?= htmlspecialchars($_GET['msg']) ?>.</div><?php endif; ?>
    <div class="card table-card">
      <div class="card-header bg-white py-3 px-4 fw-bold border-0"><i class="fa-solid fa-mobile-screen-button text-primary me-2"></i>All Products (<?= count($products) ?>)</div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light"><tr><th class="ps-4">Product</th><th>Brand</th><th>Condition</th><th>Price</th><th>Stock</th><th>Status</th><th>Featured</th><th class="pe-4">Actions</th></tr></thead>
          <tbody>
          <?php foreach($products as $p): ?>
          <tr>
            <td class="ps-4"><div class="d-flex align-items-center gap-3"><div style="width:48px;height:48px;border-radius:8px;overflow:hidden;background:#f0f0f0;flex-shrink:0;display:flex;align-items:center;justify-content:center;"><?php if(!empty($p['image'])): ?><img src="/phoneshop2/assets/img/products/<?= htmlspecialchars($p['image']) ?>" style="width:100%;height:100%;object-fit:cover;"><?php else: ?><span style="font-size:1.5rem;">📱</span><?php endif; ?></div><span class="fw-semibold"><?= htmlspecialchars($p['name']) ?></span></div></td>
            <td class="text-muted"><?= htmlspecialchars($p['brand']?:'—') ?></td>
            <td><span class="badge <?= $p['condition_type']==='new'?'bg-primary':($p['condition_type']==='used'?'bg-success':'bg-warning text-dark') ?>"><?= ucfirst($p['condition_type']) ?></span></td>
            <td><strong>FCFA <?= number_format($p['price'],0) ?></strong><?php if($p['original_price']>$p['price']): ?><br><small class="text-muted text-decoration-line-through">FCFA <?= number_format($p['original_price'],0) ?></small><?php endif; ?></td>
            <td><span class="badge <?= $p['stock']<=2?'bg-danger':($p['stock']<=5?'bg-warning text-dark':'bg-light text-dark border') ?>"><?= $p['stock'] ?></span></td>
            <td><span class="badge <?= $p['status']==='active'?'bg-success':'bg-secondary' ?>"><?= ucfirst($p['status']) ?></span></td>
            <td><?= $p['featured']?'⭐':'—' ?></td>
            <td class="pe-4">
              <div class="d-flex gap-2">
                <a href="/phoneshop2/admin/add_product.php?edit=<?= $p['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3"><i class="fa-solid fa-pen"></i></a>
                <a href="products.php?toggle=<?= $p['id'] ?>" class="btn btn-sm btn-outline-<?= $p['status']==='active'?'warning':'success' ?> rounded-pill px-3" title="<?= $p['status']==='active'?'Disable':'Enable' ?>"><i class="fa-solid fa-power-off"></i></a>
                <a href="products.php?delete=<?= $p['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Delete this product?')"><i class="fa-solid fa-trash"></i></a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($products)): ?><tr><td colspan="8" class="text-center py-5 text-muted">No products yet. <a href="/phoneshop2/admin/add_product.php">Add one →</a></td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script src="/phoneshop2/assets/js/bootstrap.bundle.min.js"></script>
</body></html>
