<?php
require_once '../config/db.php';
requireAdmin();
if(isset($_POST['update_status'])){$pdo->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$_POST['status'],(int)$_POST['order_id']]);header('Location: /phoneshop2/admin/orders.php?msg=updated');exit();}
if(isset($_GET['delete'])){$pdo->prepare("DELETE FROM orders WHERE id=?")->execute([(int)$_GET['delete']]);header('Location: /phoneshop2/admin/orders.php?msg=deleted');exit();}
$orders=$pdo->query("SELECT o.*,p.name as pname FROM orders o LEFT JOIN products p ON o.product_id=p.id ORDER BY o.created_at DESC")->fetchAll();
$pending_orders=$pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
$new_messages=$pdo->query("SELECT COUNT(*) FROM contacts WHERE status='new'")->fetchColumn();
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orders | Admin</title>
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
    .topbar{background:#fff;padding:14px 24px;box-shadow:0 2px 10px rgba(0,0,0,.06);}
    .content{padding:24px;}
    .table-card{border:none;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,.06);overflow:hidden;}
    @media(max-width:768px){.sidebar{display:none;}.main-area{margin-left:0;}}
  </style>
</head><body>
<div class="sidebar">
  <div class="sidebar-brand"><div class="brand"><i class="fa-solid fa-mobile-screen-button me-2 text-primary"></i>Phone<span>Shop</span></div><div class="text-white opacity-50 small mt-1">Admin Panel</div></div>
  <nav class="sidebar-nav">
    <a href="/phoneshop2/admin/dashboard.php" class="nav-link-side"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
    <a href="/phoneshop2/admin/products.php" class="nav-link-side"><i class="fa-solid fa-mobile-screen-button me-2"></i>Products</a>
    <a href="/phoneshop2/admin/add_product.php" class="nav-link-side"><i class="fa-solid fa-plus me-2"></i>Add Product</a>
    <a href="/phoneshop2/admin/orders.php" class="nav-link-side active"><i class="fa-solid fa-bag-shopping me-2"></i>Orders<?php if($pending_orders): ?> <span class="badge bg-warning text-dark ms-auto"><?= $pending_orders ?></span><?php endif; ?></a>
    <a href="/phoneshop2/admin/messages.php" class="nav-link-side"><i class="fa-solid fa-envelope me-2"></i>Messages<?php if($new_messages): ?> <span class="badge bg-danger ms-auto"><?= $new_messages ?></span><?php endif; ?></a>
    <hr style="border-color:rgba(255,255,255,.1);">
    <a href="/phoneshop2/index.php" class="nav-link-side" target="_blank"><i class="fa-solid fa-store me-2"></i>View Store</a>
    <a href="/phoneshop2/admin/logout.php" class="nav-link-side text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
  </nav>
</div>
<div class="main-area">
  <div class="topbar"><h5 class="mb-0 fw-bold" style="color:var(--dark);">Orders</h5></div>
  <div class="content">
    <?php if(isset($_GET['msg'])): ?><div class="alert alert-success rounded-3">✅ Order <?= htmlspecialchars($_GET['msg']) ?>.</div><?php endif; ?>
    <div class="card table-card">
      <div class="card-header bg-white py-3 px-4 fw-bold border-0"><i class="fa-solid fa-bag-shopping text-success me-2"></i>All Orders (<?= count($orders) ?>)</div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light"><tr><th class="ps-4">Customer</th><th>Product</th><th>Qty</th><th>Total</th><th>Date</th><th>Status</th><th class="pe-4">Update</th></tr></thead>
          <tbody>
          <?php foreach($orders as $o): $sc=['pending'=>'warning','confirmed'=>'info','completed'=>'success','cancelled'=>'secondary']; ?>
          <tr>
            <td class="ps-4"><div class="fw-semibold"><?= htmlspecialchars($o['customer_name']) ?></div><small class="text-muted"><?= htmlspecialchars($o['customer_email']) ?></small></td>
            <td><?= htmlspecialchars(substr($o['pname']??'Unknown',0,30)) ?></td>
            <td><?= $o['quantity'] ?></td>
            <td><strong>FCFA <?= number_format($o['total_price']??0,0) ?></strong></td>
            <td class="text-muted small"><?= date('M d, Y',strtotime($o['created_at'])) ?></td>
            <td><span class="badge bg-<?= $sc[$o['status']] ?>"><?= ucfirst($o['status']) ?></span></td>
            <td class="pe-4">
              <form method="POST" class="d-flex gap-2 align-items-center">
                <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                <select name="status" class="form-select form-select-sm rounded-pill" style="width:130px;">
                  <?php foreach(['pending','confirmed','completed','cancelled'] as $st): ?><option value="<?= $st ?>" <?= $o['status']===$st?'selected':'' ?>><?= ucfirst($st) ?></option><?php endforeach; ?>
                </select>
                <button type="submit" name="update_status" class="btn btn-sm btn-primary rounded-pill px-3"><i class="fa-solid fa-check"></i></button>
                <a href="orders.php?delete=<?= $o['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($orders)): ?><tr><td colspan="7" class="text-center py-5 text-muted">No orders yet.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script src="/phoneshop2/assets/js/bootstrap.bundle.min.js"></script>
</body></html>
