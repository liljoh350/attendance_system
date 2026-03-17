<?php
require_once '../config/db.php';
$success = $error = '';
$preselect = $_GET['product'] ?? '';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $bdate   = $_POST['booking_date'] ?? null;
    $btime   = $_POST['booking_time'] ?? null;
    if($name && $email && $message){
        $stmt = $pdo->prepare("INSERT INTO contacts (name,email,phone,subject,message,booking_date,booking_time) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$name,$email,$phone,$subject,$message,$bdate?:null,$btime?:null]);
        $success = "Thank you $name! We'll get back to you within 24 hours.";
    } else { $error = 'Please fill in all required fields.'; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us | PhoneShop</title>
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
    .contact-card{border:none;border-radius:20px;box-shadow:0 4px 30px rgba(0,0,0,.08);padding:35px;}
    .info-box{border:none;border-radius:16px;padding:25px;box-shadow:0 4px 20px rgba(0,0,0,.06);transition:.3s;}
    .info-box:hover{transform:translateY(-3px);}
    .info-icon{width:50px;height:50px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.2rem;margin-bottom:12px;}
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
        <li class="nav-item"><a class="nav-link" href="/phoneshop2/pages/products.php">Products</a></li>
        <li class="nav-item"><a class="nav-link active" href="/phoneshop2/pages/contact.php">Contact</a></li>
        <li class="nav-item ms-lg-2"><a href="/phoneshop2/admin/login.php" class="btn btn-outline-primary rounded-pill px-4">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="page-hero">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/phoneshop2/index.php" class="text-primary">Home</a></li><li class="breadcrumb-item active">Contact</li></ol></nav>
    <h1 class="fw-bold" style="color:var(--dark);">Contact <span class="text-primary">Us</span></h1>
    <p class="text-muted">Send us a message or book an appointment</p>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-5">

      <!-- FORM -->
      <div class="col-lg-7">
        <div class="contact-card">
          <h4 class="fw-bold mb-4"><i class="fa-solid fa-envelope text-primary me-2"></i>Send a Message</h4>

          <?php if($success): ?>
          <div class="alert alert-success rounded-3"><i class="fa-solid fa-circle-check me-2"></i><?= htmlspecialchars($success) ?></div>
          <?php endif; ?>
          <?php if($error): ?>
          <div class="alert alert-danger rounded-3"><i class="fa-solid fa-circle-exclamation me-2"></i><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form method="POST">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Full Name *</label>
                <input type="text" name="name" class="form-control rounded-3" placeholder="John Doe" required value="<?= htmlspecialchars($_POST['name']??'') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Email *</label>
                <input type="email" name="email" class="form-control rounded-3" placeholder="you@email.com" required value="<?= htmlspecialchars($_POST['email']??'') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Phone Number</label>
                <input type="tel" name="phone" class="form-control rounded-3" placeholder="+237 6XX XXX XXX" value="<?= htmlspecialchars($_POST['phone']??'') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Subject</label>
                <input type="text" name="subject" class="form-control rounded-3" placeholder="Inquiry about..." value="<?= htmlspecialchars($preselect?'Order: '.$preselect:($_POST['subject']??'')) ?>">
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Message *</label>
                <textarea name="message" class="form-control rounded-3" rows="4" placeholder="Tell us what you need..." required><?= htmlspecialchars($_POST['message']??($preselect?"I'm interested in: $preselect":'')) ?></textarea>
              </div>

              <!-- BOOKING -->
              <div class="col-12">
                <hr class="my-2">
                <p class="text-muted small mb-3"><i class="fa-solid fa-calendar-check me-1"></i>Optional: Book an appointment to visit our store</p>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label fw-semibold">Preferred Date</label>
                    <input type="date" name="booking_date" class="form-control rounded-3" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($_POST['booking_date']??'') ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-semibold">Preferred Time</label>
                    <select name="booking_time" class="form-select rounded-3">
                      <option value="">-- Select Time --</option>
                      <?php
                      $times=['09:00'=>'9:00 AM','10:00'=>'10:00 AM','11:00'=>'11:00 AM','12:00'=>'12:00 PM','14:00'=>'2:00 PM','15:00'=>'3:00 PM','16:00'=>'4:00 PM','17:00'=>'5:00 PM'];
                      foreach($times as $v=>$l): ?>
                      <option value="<?= $v ?>"><?= $l ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold">
                  <i class="fa-solid fa-paper-plane me-2"></i>Send Message
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- INFO -->
      <div class="col-lg-5">
        <h4 class="fw-bold mb-4">Get in Touch</h4>
        <div class="d-flex flex-column gap-3">
          <div class="info-box">
            <div class="info-icon bg-primary bg-opacity-10 text-primary"><i class="fa-solid fa-location-dot"></i></div>
            <h6 class="fw-bold">Visit Our Store</h6>
            <p class="text-muted small mb-0">123 Market Street, Downtown<br>Douala, Cameroon</p>
          </div>
          <div class="info-box">
            <div class="info-icon bg-success bg-opacity-10 text-success"><i class="fa-solid fa-phone"></i></div>
            <h6 class="fw-bold">Call Us</h6>
            <p class="text-muted small mb-0"><a href="tel:+237672036343" class="text-success">+237 672 036 343</a><br>Mon–Sat, 9AM–6PM</p>
          </div>
          <div class="info-box">
            <div class="info-icon bg-warning bg-opacity-10 text-warning"><i class="fa-brands fa-whatsapp"></i></div>
            <h6 class="fw-bold">WhatsApp</h6>
            <p class="text-muted small mb-1">Quick replies on WhatsApp</p>
            <a href="https://wa.me/237672036343" target="_blank" class="btn btn-success btn-sm rounded-pill px-3"><i class="fab fa-whatsapp me-1"></i>Chat Now</a>
          </div>
          <div class="info-box">
            <div class="info-icon bg-info bg-opacity-10 text-info"><i class="fa-solid fa-envelope"></i></div>
            <h6 class="fw-bold">Email Us</h6>
            <p class="text-muted small mb-0"><a href="mailto:shop@phoneshop.com" class="text-info">shop@phoneshop.com</a></p>
          </div>
        </div>

        <div class="mt-4 p-4 bg-primary text-white rounded-4">
          <h6 class="fw-bold mb-2"><i class="fa-solid fa-clock me-2"></i>Store Hours</h6>
          <div class="small">
            <div class="d-flex justify-content-between"><span>Monday – Friday</span><span>9:00 AM – 6:00 PM</span></div>
            <div class="d-flex justify-content-between"><span>Saturday</span><span>10:00 AM – 5:00 PM</span></div>
            <div class="d-flex justify-content-between opacity-75"><span>Sunday</span><span>Closed</span></div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<footer>
  <div class="container text-center py-2">
    <div class="footer-brand mb-1"><i class="fa-solid fa-mobile-screen-button me-2 text-primary"></i>Phone<span>Shop</span></div>
    <div class="mb-2"><a href="#" class="me-3"><i class="fab fa-facebook fa-lg"></i></a><a href="#" class="me-3"><i class="fab fa-whatsapp fa-lg"></i></a><a href="#"><i class="fab fa-instagram fa-lg"></i></a></div>
    <p class="small mb-0">&copy; <?= date('Y') ?> PhoneShop. All rights reserved.</p>
  </div>
</footer>
<script src="/phoneshop2/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
