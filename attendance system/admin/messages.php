<?php
require_once '../config/db.php';
requireAdmin();
if(isset($_GET['mark'])){ $pdo->prepare("UPDATE contacts SET status='read' WHERE id=?")->execute([(int)$_GET['mark']]); header('Location: /phoneshop2/admin/messages.php'); exit(); }
if(isset($_GET['delete'])){ $pdo->prepare("DELETE FROM contacts WHERE id=?")->execute([(int)$_GET['delete']]); header('Location: /phoneshop2/admin/messages.php?msg=deleted'); exit(); }
$messages=$pdo->query("SELECT * FROM contacts ORDER BY created_at DESC")->fetchAll();
$pending_orders=$pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
$new_messages=$pdo->query("SELECT COUNT(*) FROM contacts WHERE status='new'")->fetchColumn();
// View single
$view=null; if(isset($_GET['view'])){ $s=$pdo->prepare("SELECT * FROM contacts WHERE id=?"); $s->execute([(int)$_GET['view']]); $view=$s->fetch(); if($view&&$view['status']==='new'){$pdo->prepare("UPDATE contacts SET status='read' WHERE id=?")->execute([$view['id']]);$view['status']='read';} }
?>
<!DOCTYPE html><html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Messages | Admin</title>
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
    .msg-card{border:none;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,.06);overflow:hidden;}
    .msg-row{cursor:pointer;transition:.2s;}
    .msg-row:hover{background:#f8f9ff;}
    .msg-row.unread td{font-weight:700;background:#fffbf0;}
    @media(max-width:768px){.sidebar{display:none;}.main-area{margin-left:0;}}
  </style>
</head><body>
<div class="sidebar">
  <div class="sidebar-brand"><div class="brand"><i class="fa-solid fa-mobile-screen-button me-2 text-primary"></i>Phone<span>Shop</span></div><div class="text-white opacity-50 small mt-1">Admin Panel</div></div>
  <nav class="sidebar-nav">
    <a href="/phoneshop2/admin/dashboard.php" class="nav-link-side"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
    <a href="/phoneshop2/admin/products.php" class="nav-link-side"><i class="fa-solid fa-mobile-screen-button me-2"></i>Products</a>
    <a href="/phoneshop2/admin/add_product.php" class="nav-link-side"><i class="fa-solid fa-plus me-2"></i>Add Product</a>
    <a href="/phoneshop2/admin/orders.php" class="nav-link-side"><i class="fa-solid fa-bag-shopping me-2"></i>Orders<?php if($pending_orders): ?> <span class="badge bg-warning text-dark ms-auto"><?= $pending_orders ?></span><?php endif; ?></a>
    <a href="/phoneshop2/admin/messages.php" class="nav-link-side active"><i class="fa-solid fa-envelope me-2"></i>Messages<?php if($new_messages): ?> <span class="badge bg-danger ms-auto"><?= $new_messages ?></span><?php endif; ?></a>
    <hr style="border-color:rgba(255,255,255,.1);">
    <a href="/phoneshop2/index.php" class="nav-link-side" target="_blank"><i class="fa-solid fa-store me-2"></i>View Store</a>
    <a href="/phoneshop2/admin/logout.php" class="nav-link-side text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
  </nav>
</div>
<div class="main-area">
  <div class="topbar"><h5 class="mb-0 fw-bold" style="color:var(--dark);">Messages (<?= $new_messages ?> new)</h5></div>
  <div class="content">
    <?php if(isset($_GET['msg'])): ?><div class="alert alert-success rounded-3">✅ Message deleted.</div><?php endif; ?>

    <?php if($view): ?>
    <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div><h5 class="fw-bold mb-1"><?= htmlspecialchars($view['subject']?:'(No Subject)') ?></h5>
          <p class="text-muted small mb-0">From <strong><?= htmlspecialchars($view['name']) ?></strong> — <?= htmlspecialchars($view['email']) ?> <?= $view['phone']?"· ".$view['phone']:'' ?></p>
          <p class="text-muted small"><?= date('M d, Y H:i',strtotime($view['created_at'])) ?></p>
        </div>
        <a href="/phoneshop2/admin/messages.php" class="btn btn-outline-secondary rounded-pill px-3 btn-sm">✕ Close</a>
      </div>
      <div class="bg-light rounded-3 p-3 mb-3"><?= nl2br(htmlspecialchars($view['message'])) ?></div>
      <?php if($view['booking_date']): ?>
      <div class="alert alert-info rounded-3 mb-0"><i class="fa-solid fa-calendar-check me-2"></i>Appointment requested: <strong><?= date('M d, Y',strtotime($view['booking_date'])) ?></strong> at <?= $view['booking_time']?date('H:i',strtotime($view['booking_time'])):'—' ?></div>
      <?php endif; ?>
      <div class="mt-3 d-flex gap-2">
        <a href="mailto:<?= $view['email'] ?>?subject=Re: <?= urlencode($view['subject']??'') ?>" class="btn btn-primary rounded-pill px-4"><i class="fa-solid fa-reply me-2"></i>Reply via Email</a>
        <a href="messages.php?delete=<?= $view['id'] ?>" class="btn btn-outline-danger rounded-pill px-4" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash me-2"></i>Delete</a>
      </div>
    </div>
    <?php endif; ?>

    <div class="card msg-card">
      <div class="card-header bg-white py-3 px-4 fw-bold border-0"><i class="fa-solid fa-inbox text-primary me-2"></i>All Messages</div>
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light"><tr><th class="ps-4">From</th><th>Subject</th><th>Date</th><th>Booking</th><th>Status</th><th class="pe-4">Actions</th></tr></thead>
          <tbody>
          <?php foreach($messages as $m): ?>
          <tr class="msg-row <?= $m['status']==='new'?'unread':'' ?>" onclick="window.location='messages.php?view=<?= $m['id'] ?>'">
            <td class="ps-4"><div><?= htmlspecialchars($m['name']) ?></div><small class="text-muted"><?= htmlspecialchars($m['email']) ?></small></td>
            <td><?= htmlspecialchars(substr($m['subject']?:'(no subject)',0,40)) ?></td>
            <td class="text-muted small"><?= date('M d, Y',strtotime($m['created_at'])) ?></td>
            <td><?= $m['booking_date']?'<span class="badge bg-info">'.date('M d',strtotime($m['booking_date'])).'</span>':'—' ?></td>
            <td><span class="badge <?= $m['status']==='new'?'bg-danger':($m['status']==='read'?'bg-secondary':'bg-success') ?>"><?= ucfirst($m['status']) ?></span></td>
            <td class="pe-4" onclick="event.stopPropagation()">
              <div class="d-flex gap-2">
                <a href="messages.php?view=<?= $m['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3"><i class="fa-solid fa-eye"></i></a>
                <a href="messages.php?delete=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Delete?')"><i class="fa-solid fa-trash"></i></a>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($messages)): ?><tr><td colspan="6" class="text-center py-5 text-muted">No messages yet.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script src="/phoneshop2/assets/js/bootstrap.bundle.min.js"></script>
</body></html>
