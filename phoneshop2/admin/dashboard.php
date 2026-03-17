<?php
require_once '../config/db.php';
requireAdmin();
$total_products = $pdo->query("SELECT COUNT(*) FROM products WHERE status='active'")->fetchColumn();
$total_orders   = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_messages = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$new_messages   = $pdo->query("SELECT COUNT(*) FROM contacts WHERE status='new'")->fetchColumn();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
$low_stock      = $pdo->query("SELECT COUNT(*) FROM products WHERE stock<=2 AND status='active'")->fetchColumn();
$recent_messages= $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recent_orders  = $pdo->query("SELECT o.*,p.name as pname FROM orders o LEFT JOIN products p ON o.product_id=p.id ORDER BY o.created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | PhoneShop Admin</title>
  <link rel="stylesheet" href="/phoneshop2/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="/phoneshop2/assets/css/icons.css">
  <style>
    :root{--primary:#0061f2;--dark:#012970;--orange:#ff6b00;}
    body{font-family:'Segoe UI',sans-serif;background:#f4f6fb;}
    .sidebar{width:240px;background:var(--dark);min-height:100vh;position:fixed;top:0;left:0;z-index:100;display:flex;flex-direction:column;}
    .sidebar-brand{padding:20px 20px 14px;border-bottom:1px solid rgba(255,255,255,.1);}
    .sidebar-brand .brand{font-weight:800;font-size:1.3rem;color:#fff;}
    .sidebar-brand .brand span{color:var(--orange);}
    .sidebar-nav{padding:14px 10px;flex:1;}
    .nav-link-side{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;color:rgba(255,255,255,.7);font-weight:600;font-size:.9rem;transition:.2s;margin-bottom:2px;}
    .nav-link-side:hover,.nav-link-side.active{background:rgba(255,255,255,.1);color:#fff;}
    .nav-link-side .icon{width:20px;text-align:center;}
    .sidebar-footer{padding:16px;border-top:1px solid rgba(255,255,255,.1);}
    .main-area{margin-left:240px;padding:0;}
    .topbar{background:#fff;padding:14px 24px;box-shadow:0 2px 10px rgba(0,0,0,.06);display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:50;}
    .content{padding:24px;}
    .stat-card{border:none;border-radius:16px;padding:24px;box-shadow:0 4px 20px rgba(0,0,0,.06);transition:.3s;}
    .stat-card:hover{transform:translateY(-3px);}
    .stat-icon{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:14px;}
    .stat-num{font-size:2rem;font-weight:800;line-height:1;}
    .table-card{border:none;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,.06);overflow:hidden;}
    .table-card .card-header{background:#fff;border-bottom:1px solid #f0f0f0;padding:16px 20px;font-weight:700;}
    @media(max-width:768px){.sidebar{display:none;}.main-area{margin-left:0;}}
  </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="sidebar-brand">
    <div class="brand"><i class="fa-solid fa-mobile-screen-button me-2" style="color:var(--primary);"></i>Phone<span>Shop</span></div>
    <div class="text-white opacity-50 small mt-1">Admin Panel</div>
  </div>
  <nav class="sidebar-nav">
    <a href="/phoneshop2/admin/dashboard.php" class="nav-link-side active"><span class="icon"><i class="fa-solid fa-gauge"></i></span>Dashboard</a>
    <a href="/phoneshop2/admin/products.php" class="nav-link-side"><span class="icon"><i class="fa-solid fa-mobile-screen-button"></i></span>Products</a>
    <a href="/phoneshop2/admin/add_product.php" class="nav-link-side"><span class="icon"><i class="fa-solid fa-plus"></i></span>Add Product</a>
    <a href="/phoneshop2/admin/orders.php" class="nav-link-side"><span class="icon"><i class="fa-solid fa-bag-shopping"></i></span>Orders <?php if($pending_orders>0): ?><span class="badge bg-warning text-dark ms-auto"><?= $pending_orders ?></span><?php endif; ?></a>
    <a href="/phoneshop2/admin/messages.php" class="nav-link-side"><span class="icon"><i class="fa-solid fa-envelope"></i></span>Messages <?php if($new_messages>0): ?><span class="badge bg-danger ms-auto"><?= $new_messages ?></span><?php endif; ?></a>
    <hr style="border-color:rgba(255,255,255,.1);margin:10px 4px;">
    <a href="/phoneshop2/index.php" class="nav-link-side" target="_blank"><span class="icon"><i class="fa-solid fa-store"></i></span>View Store</a>
    <a href="/phoneshop2/admin/logout.php" class="nav-link-side text-danger"><span class="icon"><i class="fa-solid fa-right-from-bracket"></i></span>Logout</a>
  </nav>
  <div class="sidebar-footer">
    <div class="text-white opacity-60 small"><i class="fa-solid fa-user me-2"></i><?= htmlspecialchars($_SESSION['admin_name']) ?></div>
  </div>
</div>

<!-- MAIN -->
<div class="main-area">
  <div class="topbar">
    <h5 class="mb-0 fw-bold" style="color:var(--dark);">Dashboard</h5>
    <div class="d-flex align-items-center gap-3">
      <?php if($new_messages>0): ?><a href="/phoneshop2/admin/messages.php" class="btn btn-sm btn-danger rounded-pill"><i class="fa-solid fa-envelope me-1"></i><?= $new_messages ?> New</a><?php endif; ?>
      <span class="text-muted small"><?= date('D, M d Y') ?></span>
    </div>
  </div>

  <div class="content">

    <?php if($low_stock>0): ?>
    <div class="alert alert-warning rounded-3 mb-4"><i class="fa-solid fa-triangle-exclamation me-2"></i><strong><?= $low_stock ?> product<?= $low_stock>1?'s':'' ?></strong> running low on stock. <a href="/phoneshop2/admin/products.php" class="alert-link">Review inventory →</a></div>
    <?php endif; ?>

    <!-- STAT CARDS -->
    <div class="row g-4 mb-4">
      <div class="col-md-3 col-6">
        <div class="stat-card bg-white">
          <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="fa-solid fa-mobile-screen-button"></i></div>
          <div class="stat-num text-primary"><?= $total_products ?></div>
          <p class="text-muted small mb-0 mt-1">Active Products</p>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="stat-card bg-white">
          <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fa-solid fa-bag-shopping"></i></div>
          <div class="stat-num text-success"><?= $total_orders ?></div>
          <p class="text-muted small mb-0 mt-1">Total Orders</p>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="stat-card bg-white">
          <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="fa-solid fa-envelope"></i></div>
          <div class="stat-num text-warning"><?= $total_messages ?></div>
          <p class="text-muted small mb-0 mt-1">Messages</p>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="stat-card bg-white">
          <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="fa-solid fa-clock"></i></div>
          <div class="stat-num text-danger"><?= $pending_orders ?></div>
          <p class="text-muted small mb-0 mt-1">Pending Orders</p>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <!-- RECENT MESSAGES -->
      <div class="col-lg-6">
        <div class="card table-card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fa-solid fa-envelope text-primary me-2"></i>Recent Messages</span>
            <a href="/phoneshop2/admin/messages.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
          </div>
          <div class="card-body p-0">
            <table class="table table-hover mb-0">
              <tbody>
              <?php foreach($recent_messages as $m): ?>
              <tr>
                <td class="ps-3">
                  <div class="fw-semibold small"><?= htmlspecialchars($m['name']) ?> <?php if($m['status']==='new'): ?><span class="badge bg-danger ms-1">New</span><?php endif; ?></div>
                  <div class="text-muted" style="font-size:.78rem;"><?= htmlspecialchars(substr($m['subject']?:'(no subject)',0,40)) ?></div>
                </td>
                <td class="text-muted pe-3" style="font-size:.75rem;vertical-align:middle;white-space:nowrap;"><?= date('M d',strtotime($m['created_at'])) ?></td>
              </tr>
              <?php endforeach; ?>
              <?php if(empty($recent_messages)): ?>
              <tr><td colspan="2" class="text-center text-muted py-4">No messages yet</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- RECENT ORDERS -->
      <div class="col-lg-6">
        <div class="card table-card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fa-solid fa-bag-shopping text-success me-2"></i>Recent Orders</span>
            <a href="/phoneshop2/admin/orders.php" class="btn btn-sm btn-outline-success rounded-pill px-3">View All</a>
          </div>
          <div class="card-body p-0">
            <table class="table table-hover mb-0">
              <tbody>
              <?php foreach($recent_orders as $o): $sc=['pending'=>'warning','confirmed'=>'info','completed'=>'success','cancelled'=>'secondary']; ?>
              <tr>
                <td class="ps-3">
                  <div class="fw-semibold small"><?= htmlspecialchars($o['customer_name']) ?></div>
                  <div class="text-muted" style="font-size:.78rem;"><?= htmlspecialchars(substr($o['pname']??'Unknown',0,30)) ?></div>
                </td>
                <td class="pe-3" style="vertical-align:middle;">
                  <span class="badge bg-<?= $sc[$o['status']]??'secondary' ?>"><?= ucfirst($o['status']) ?></span>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if(empty($recent_orders)): ?>
              <tr><td colspan="2" class="text-center text-muted py-4">No orders yet</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
<script src="/phoneshop2/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
