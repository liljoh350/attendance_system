<?php
/**
 * PhoneShop — Admin Password Reset Utility
 * Place this file in: C:\xampp\htdocs\phoneshop2\reset.php
 * Visit: http://localhost/phoneshop2/reset.php
 * DELETE this file after use!
 */

$host = 'localhost';
$db   = 'phoneshop';
$user = 'root';
$pass = '';

$message = '';
$status  = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if admins table exists
    $tables = $pdo->query("SHOW TABLES LIKE 'admins'")->fetchAll();

    if (empty($tables)) {
        // Create admins table and insert admin
        $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            email VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        $hash = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO admins (username, password, email) VALUES (?, ?, ?)")
            ->execute(['admin', $hash, 'admin@phoneshop.com']);
        $status  = 'created';
        $message = '✅ Admin table created and admin user inserted!';
    } else {
        // Table exists — reset/update the password
        $hash = password_hash('admin123', PASSWORD_DEFAULT);

        // Check if admin user exists
        $exists = $pdo->query("SELECT COUNT(*) FROM admins WHERE username='admin'")->fetchColumn();

        if ($exists) {
            $pdo->prepare("UPDATE admins SET password=? WHERE username='admin'")
                ->execute([$hash]);
            $status  = 'updated';
            $message = '✅ Admin password has been reset!';
        } else {
            $pdo->prepare("INSERT INTO admins (username, password, email) VALUES (?, ?, ?)")
                ->execute(['admin', $hash, 'admin@phoneshop.com']);
            $status  = 'inserted';
            $message = '✅ Admin user created!';
        }
    }

    // Show current admins
    $admins = $pdo->query("SELECT id, username, email, created_at FROM admins")->fetchAll();

} catch (PDOException $e) {
    $status  = 'error';
    $message = '❌ Database Error: ' . $e->getMessage();
    $admins  = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Admin | PhoneShop</title>
  <link rel="stylesheet" href="/phoneshop2/assets/css/bootstrap.min.css">
  <style>
    body { background: linear-gradient(135deg, #012970, #0061f2); min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', sans-serif; padding: 20px; }
    .box { background: #fff; border-radius: 20px; padding: 40px; max-width: 500px; width: 100%; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
    h3 { color: #012970; font-weight: 800; }
    .creds { background: #f0f7ff; border-left: 4px solid #0061f2; padding: 14px 18px; border-radius: 8px; margin-top: 16px; }
    .warn { background: #fff3cd; border-left: 4px solid #ffc107; padding: 12px 16px; border-radius: 8px; margin-top: 14px; font-size: .88rem; }
  </style>
</head>
<body>
<div class="box">
  <div class="text-center mb-4">
    <div style="font-size:3rem;">🔧</div>
    <h3>Admin Password Reset</h3>
    <p class="text-muted small">PhoneShop Utility</p>
  </div>

  <?php if ($message): ?>
  <div class="alert alert-<?= $status==='error'?'danger':'success' ?> rounded-3">
    <?= $message ?>
  </div>
  <?php endif; ?>

  <?php if ($status !== 'error'): ?>
  <div class="creds">
    <p class="mb-1 fw-bold">✅ Use these credentials to login:</p>
    <p class="mb-1">Username: <strong><code>admin</code></strong></p>
    <p class="mb-0">Password: <strong><code>admin123</code></strong></p>
  </div>

  <?php if (!empty($admins)): ?>
  <div class="mt-4">
    <p class="fw-bold small text-muted mb-2">ADMIN ACCOUNTS IN DATABASE:</p>
    <table class="table table-sm table-bordered rounded">
      <thead class="table-light"><tr><th>ID</th><th>Username</th><th>Email</th></tr></thead>
      <tbody>
      <?php foreach ($admins as $a): ?>
      <tr><td><?= $a['id'] ?></td><td><?= htmlspecialchars($a['username']) ?></td><td><?= htmlspecialchars($a['email']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>

  <div class="text-center mt-4">
    <a href="/phoneshop2/admin/login.php" class="btn btn-primary rounded-pill px-5 fw-bold">
      Go to Login →
    </a>
  </div>

  <div class="warn">
    ⚠️ <strong>Security:</strong> Delete this file after logging in!<br>
    <code>C:\xampp\htdocs\phoneshop2\reset.php</code>
  </div>
  <?php endif; ?>
</div>
</body>
</html>
