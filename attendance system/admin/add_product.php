<?php
require_once '../config/db.php';
requireAdmin();
$success=$error=''; $product=null;
$edit_id=(int)($_GET['edit']??0);
if($edit_id){ $stmt=$pdo->prepare("SELECT * FROM products WHERE id=?"); $stmt->execute([$edit_id]); $product=$stmt->fetch(); }
$categories=$pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$pending_orders=$pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn();
$new_messages=$pdo->query("SELECT COUNT(*) FROM contacts WHERE status='new'")->fetchColumn();

// --- IMAGE UPLOAD HANDLER ---
function handleImageUpload($existing_image='') {
    if(empty($_FILES['image']['name'])) return $existing_image; // no new file
    $file     = $_FILES['image'];
    $allowed  = ['image/jpeg','image/jpg','image/png','image/webp','image/gif'];
    $max_size = 5 * 1024 * 1024; // 5MB
    if(!in_array($file['type'], $allowed))   { throw new Exception('Only JPG, PNG, WEBP, GIF images allowed.'); }
    if($file['size'] > $max_size)            { throw new Exception('Image must be under 5MB.'); }
    if($file['error'] !== UPLOAD_ERR_OK)     { throw new Exception('Upload failed. Try again.'); }
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = 'product_' . time() . '_' . rand(100,999) . '.' . $ext;
    $dest     = __DIR__ . '/../assets/img/products/' . $filename;
    if(!is_dir(dirname($dest))) mkdir(dirname($dest), 0755, true);
    if(!move_uploaded_file($file['tmp_name'], $dest)) { throw new Exception('Could not save image.'); }
    // Delete old image if replacing
    if($existing_image && file_exists(__DIR__.'/../assets/img/products/'.$existing_image)) {
        @unlink(__DIR__.'/../assets/img/products/'.$existing_image);
    }
    return $filename;
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name    = trim($_POST['name']??'');
    $brand   = trim($_POST['brand']??'');
    $price   = (float)$_POST['price'];
    $orig    = (float)($_POST['original_price']??0);
    $stock   = (int)$_POST['stock'];
    $cid     = (int)$_POST['category_id'];
    $ctype   = $_POST['condition_type']??'new';
    $desc    = trim($_POST['description']??'');
    $specs   = trim($_POST['specs']??'');
    $featured= isset($_POST['featured'])?1:0;
    $status  = $_POST['status']??'active';

    if($name && $price>0){
        try {
            $image = handleImageUpload($product['image']??'');
            if($edit_id){
                $pdo->prepare("UPDATE products SET name=?,brand=?,price=?,original_price=?,stock=?,category_id=?,condition_type=?,description=?,specs=?,featured=?,status=?,image=? WHERE id=?")
                    ->execute([$name,$brand,$price,$orig,$stock,$cid,$ctype,$desc,$specs,$featured,$status,$image,$edit_id]);
                $success='Product updated successfully!';
            } else {
                $pdo->prepare("INSERT INTO products (name,brand,price,original_price,stock,category_id,condition_type,description,specs,featured,status,image) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")
                    ->execute([$name,$brand,$price,$orig,$stock,$cid,$ctype,$desc,$specs,$featured,$status,$image]);
                $success='Product added successfully!';
                $edit_id=$pdo->lastInsertId();
            }
            if($edit_id){ $s=$pdo->prepare("SELECT * FROM products WHERE id=?"); $s->execute([$edit_id]); $product=$s->fetch(); }
        } catch(Exception $e) {
            $error = $e->getMessage();
        }
    } else { $error='Product name and price are required.'; }
}
$p=$product??[];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $edit_id?'Edit Product':'Add Product' ?> | Admin</title>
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
    .form-card{border:none;border-radius:16px;box-shadow:0 4px 20px rgba(0,0,0,.06);padding:28px;background:#fff;}
    .form-control,.form-select{border-radius:10px;border:1.5px solid #e0e0e0;}
    .form-control:focus,.form-select:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(0,97,242,.1);}

    /* IMAGE UPLOAD ZONE */
    .upload-zone{border:2.5px dashed #c0cfe8;border-radius:16px;padding:30px 20px;text-align:center;background:#f8fbff;cursor:pointer;transition:.3s;position:relative;}
    .upload-zone:hover,.upload-zone.dragover{border-color:var(--primary);background:#eef4ff;}
    .upload-zone input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;}
    .upload-zone .upload-icon{font-size:3rem;margin-bottom:8px;display:block;}
    .upload-zone p{margin:0;color:#666;font-size:.9rem;}
    .upload-zone strong{color:var(--primary);}
    .img-preview{width:100%;max-height:220px;object-fit:cover;border-radius:12px;display:none;margin-top:14px;box-shadow:0 4px 16px rgba(0,0,0,.12);}
    .img-preview.visible{display:block;}
    .current-img{width:100%;max-height:220px;object-fit:cover;border-radius:12px;box-shadow:0 4px 16px rgba(0,0,0,.12);}
    .remove-img-btn{position:absolute;top:8px;right:8px;background:rgba(220,53,69,.9);color:#fff;border:none;border-radius:50%;width:28px;height:28px;font-size:.75rem;cursor:pointer;display:flex;align-items:center;justify-content:center;}

    @media(max-width:768px){.sidebar{display:none;}.main-area{margin-left:0;}}
  </style>
</head>
<body>

<div class="sidebar">
  <div class="sidebar-brand">
    <div class="brand"><i class="fa-solid fa-mobile-screen-button me-2 text-primary"></i>Phone<span>Shop</span></div>
    <div class="text-white opacity-50 small mt-1">Admin Panel</div>
  </div>
  <nav class="sidebar-nav">
    <a href="/phoneshop2/admin/dashboard.php" class="nav-link-side"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
    <a href="/phoneshop2/admin/products.php" class="nav-link-side"><i class="fa-solid fa-mobile-screen-button me-2"></i>Products</a>
    <a href="/phoneshop2/admin/add_product.php" class="nav-link-side active"><i class="fa-solid fa-plus me-2"></i>Add Product</a>
    <a href="/phoneshop2/admin/orders.php" class="nav-link-side"><i class="fa-solid fa-bag-shopping me-2"></i>Orders<?php if($pending_orders): ?> <span class="badge bg-warning text-dark ms-auto"><?= $pending_orders ?></span><?php endif; ?></a>
    <a href="/phoneshop2/admin/messages.php" class="nav-link-side"><i class="fa-solid fa-envelope me-2"></i>Messages<?php if($new_messages): ?> <span class="badge bg-danger ms-auto"><?= $new_messages ?></span><?php endif; ?></a>
    <hr style="border-color:rgba(255,255,255,.1);">
    <a href="/phoneshop2/index.php" class="nav-link-side" target="_blank"><i class="fa-solid fa-store me-2"></i>View Store</a>
    <a href="/phoneshop2/admin/logout.php" class="nav-link-side text-danger"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
  </nav>
</div>

<div class="main-area">
  <div class="topbar">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="/phoneshop2/admin/products.php" class="text-primary">Products</a></li>
        <li class="breadcrumb-item active"><?= $edit_id?'Edit Product':'Add Product' ?></li>
      </ol>
    </nav>
    <a href="/phoneshop2/admin/products.php" class="btn btn-outline-secondary rounded-pill px-4">← Back</a>
  </div>

  <div class="content">
    <?php if($success): ?>
    <div class="alert alert-success rounded-3">✅ <?= $success ?> <a href="/phoneshop2/admin/products.php" class="alert-link">View all →</a></div>
    <?php endif; ?>
    <?php if($error): ?>
    <div class="alert alert-danger rounded-3">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="form-card">
      <h5 class="fw-bold mb-4"><?= $edit_id?'✏️ Edit Product':'➕ Add New Product' ?></h5>

      <form method="POST" enctype="multipart/form-data">
        <div class="row g-4">

          <!-- LEFT: FORM FIELDS -->
          <div class="col-lg-8">
            <div class="row g-3">
              <div class="col-md-8">
                <label class="form-label fw-semibold">Product Name *</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. iPhone 15 Pro Max" required value="<?= htmlspecialchars($p['name']??'') ?>">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold">Brand</label>
                <input type="text" name="brand" class="form-control" placeholder="Apple, Samsung..." value="<?= htmlspecialchars($p['brand']??'') ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Price (FCFA) *</label>
                <input type="number" name="price" class="form-control" step="1" min="0" required value="<?= $p['price']??'' ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Original Price</label>
                <input type="number" name="original_price" class="form-control" step="1" min="0" placeholder="0" value="<?= $p['original_price']??'' ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Stock</label>
                <input type="number" name="stock" class="form-control" min="0" value="<?= $p['stock']??0 ?>">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-semibold">Condition</label>
                <select name="condition_type" class="form-select">
                  <?php foreach(['new'=>'New','used'=>'Used','refurbished'=>'Refurbished'] as $v=>$l): ?>
                  <option value="<?= $v ?>" <?= ($p['condition_type']??'new')===$v?'selected':'' ?>><?= $l ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Category</label>
                <select name="category_id" class="form-select">
                  <option value="">-- Select Category --</option>
                  <?php foreach($categories as $c): ?>
                  <option value="<?= $c['id'] ?>" <?= ($p['category_id']??0)==$c['id']?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold">Status</label>
                <select name="status" class="form-select">
                  <option value="active"   <?= ($p['status']??'active')==='active'?'selected':'' ?>>Active</option>
                  <option value="inactive" <?= ($p['status']??'')==='inactive'?'selected':'' ?>>Inactive</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Specs <span class="text-muted fw-normal">(short line)</span></label>
                <input type="text" name="specs" class="form-control" placeholder='6.7" OLED | 256GB | 48MP Camera' value="<?= htmlspecialchars($p['specs']??'') ?>">
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Full product description..."><?= htmlspecialchars($p['description']??'') ?></textarea>
              </div>
              <div class="col-12">
                <div class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="featured" id="featured" <?= ($p['featured']??0)?'checked':'' ?>>
                  <label class="form-check-label fw-semibold" for="featured">⭐ Feature on homepage</label>
                </div>
              </div>
            </div>
          </div>

          <!-- RIGHT: IMAGE UPLOAD -->
          <div class="col-lg-4">
            <label class="form-label fw-semibold">Product Image</label>

            <div class="upload-zone" id="uploadZone">
              <input type="file" name="image" id="imageInput" accept="image/jpeg,image/png,image/webp,image/gif">
              <span class="upload-icon">🖼️</span>
              <p><strong>Click to upload</strong> or drag & drop</p>
              <p class="mt-1 text-muted" style="font-size:.8rem;">JPG, PNG, WEBP, GIF — Max 5MB</p>
            </div>

            <!-- New image preview -->
            <div class="position-relative mt-2" id="previewWrap" style="display:none;">
              <img id="imgPreview" src="" class="current-img" alt="Preview">
              <button type="button" class="remove-img-btn" onclick="clearImage()" title="Remove">✕</button>
            </div>

            <!-- Current saved image (edit mode) -->
            <?php if(!empty($p['image'])): ?>
            <div class="mt-3" id="currentImgWrap">
              <p class="text-muted small mb-1">Current image:</p>
              <div class="position-relative">
                <img src="/phoneshop2/assets/img/products/<?= htmlspecialchars($p['image']) ?>" class="current-img" alt="Current">
                <a href="/phoneshop2/admin/delete_image.php?id=<?= $edit_id ?>" class="remove-img-btn" onclick="return confirm('Remove this image?')" title="Delete image">✕</a>
              </div>
            </div>
            <?php endif; ?>

            <div class="mt-3 p-3 bg-light rounded-3">
              <p class="small text-muted mb-0">💡 <strong>Tips:</strong> Use a clean white background. Square images (1:1) look best on product cards.</p>
            </div>
          </div>

        </div><!-- end row -->

        <hr class="my-4">
        <div class="d-flex gap-3">
          <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold btn-lg">
            💾 <?= $edit_id?'Save Changes':'Add Product' ?>
          </button>
          <a href="/phoneshop2/admin/products.php" class="btn btn-outline-secondary rounded-pill px-4 btn-lg">Cancel</a>
        </div>
      </form>
    </div><!-- form-card -->
  </div><!-- content -->
</div><!-- main-area -->

<script src="/phoneshop2/assets/js/bootstrap.bundle.min.js"></script>
<script>
const input    = document.getElementById('imageInput');
const zone     = document.getElementById('uploadZone');
const preview  = document.getElementById('imgPreview');
const prevWrap = document.getElementById('previewWrap');
const curWrap  = document.getElementById('currentImgWrap');

input.addEventListener('change', function(){
    if(this.files && this.files[0]){
        const reader = new FileReader();
        reader.onload = e => {
            preview.src = e.target.result;
            prevWrap.style.display = 'block';
            zone.style.display = 'none';
            if(curWrap) curWrap.style.display = 'none';
        };
        reader.readAsDataURL(this.files[0]);
    }
});

// Drag & drop
zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('dragover'); });
zone.addEventListener('dragleave', e => { zone.classList.remove('dragover'); });
zone.addEventListener('drop',      e => {
    e.preventDefault();
    zone.classList.remove('dragover');
    const files = e.dataTransfer.files;
    if(files.length){ input.files = files; input.dispatchEvent(new Event('change')); }
});

function clearImage(){
    input.value = '';
    preview.src = '';
    prevWrap.style.display = 'none';
    zone.style.display = 'block';
}
</script>
</body>
</html>
