<?php
require_once '../config/db.php';
if(isAdminLoggedIn()) { header('Location: /phoneshop2/admin/dashboard.php'); exit(); }
$error = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username = trim($_POST['username']??'');
    $password = $_POST['password']??'';
    if($username && $password){
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username=? LIMIT 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if($admin && password_verify($password,$admin['password'])){
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            header('Location: /phoneshop2/admin/dashboard.php'); exit();
        }
    }
    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | PhoneShop</title>
  <link rel="stylesheet" href="/phoneshop2/assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="/phoneshop2/assets/css/icons.css">
  <style>
    :root{--primary:#0061f2;--dark:#012970;--orange:#ff6b00;}
    body{font-family:'Segoe UI',sans-serif;background:linear-gradient(135deg,var(--dark),#0a4a8a);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;}
    .login-box{background:#fff;border-radius:24px;padding:45px 40px;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,0.3);}
    .brand-icon{width:70px;height:70px;background:linear-gradient(135deg,var(--primary),var(--dark));border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 16px;}
    .form-control{border-radius:10px;padding:12px 16px;border:1.5px solid #e0e0e0;}
    .form-control:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(0,97,242,.1);}
    .btn-login{background:linear-gradient(135deg,var(--primary),var(--dark));border:none;border-radius:10px;padding:13px;font-weight:700;font-size:1rem;}
    .btn-login:hover{opacity:.9;transform:translateY(-1px);}
    @media(max-width:480px){.login-box{padding:30px 24px;}}
  </style>
</head>
<body>
  <div class="login-box text-center">
    <div class="brand-icon text-white mx-auto"><i class="fa-solid fa-mobile-screen-button"></i></div>
    <h4 class="fw-bold mb-1" style="color:var(--dark);">Phone<span style="color:var(--orange);">Shop</span></h4>
    <p class="text-muted small mb-4">Admin Panel Login</p>

    <?php if($error): ?>
    <div class="alert alert-danger rounded-3 text-start"><i class="fa-solid fa-circle-exclamation me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="text-start">
      <div class="mb-3">
        <label class="form-label fw-semibold">Username</label>
        <div class="input-group">
          <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-user text-muted"></i></span>
          <input type="text" name="username" class="form-control border-start-0 ps-0" placeholder="admin" required autofocus value="<?= htmlspecialchars($_POST['username']??'') ?>">
        </div>
      </div>
      <div class="mb-4">
        <label class="form-label fw-semibold">Password</label>
        <div class="input-group">
          <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-lock text-muted"></i></span>
          <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="••••••••" required>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-login w-100 text-white">
        <i class="fa-solid fa-right-to-bracket me-2"></i>Login to Admin Panel
      </button>
    </form>

    <div class="mt-4 p-3 bg-light rounded-3 text-start">
      <p class="small mb-1 fw-bold text-muted">Demo credentials:</p>
      <p class="small mb-0">Username: <code>admin</code> &nbsp; Password: <code>admin123</code></p>
    </div>

    <a href="/phoneshop2/index.php" class="btn btn-link text-muted mt-3 small"><i class="fa-solid fa-arrow-left me-1"></i>Back to Store</a>
  </div>
<script src="/phoneshop2/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
