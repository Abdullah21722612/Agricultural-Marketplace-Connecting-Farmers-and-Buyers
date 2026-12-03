<?php
// farmer/add_product.php - Ultra-compact Add Product
$pageTitle = 'ফসল যোগ';
require_once __DIR__ . '/../includes/header.php';
require_role('farmer');
$crops = q("SELECT * FROM crops ORDER BY crop_name ASC")->fetchAll();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cid = (int)$_POST['crop_id']; $pn = sanitize($_POST['product_name']); $q = (float)$_POST['quantity']; $pr = (float)$_POST['price_per_kg'];
    if (!$cid || !$pn || $q <= 0 || $pr <= 0) { $err = 'সঠিক তথ্য ও পরিমাণ দিন।'; }
    else {
        q("INSERT INTO products (farmer_id, crop_id, product_name, description, quantity, price_per_kg, district, upazila, harvest_date, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'available', NOW())",
          [$user['id'], $cid, $pn, sanitize($_POST['description']??''), $q, $pr, sanitize($_POST['district']), sanitize($_POST['upazila']), sanitize($_POST['harvest_date'])]);
        run_smart_matching_for_product($pdo, $pdo->lastInsertId());
        set_flash('success', 'ফসল প্রকাশিত হয়েছে!');
        header("Location: /farmer/manage_products.php"); exit;
    }
}
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card p-3">
<h6 class="fw-bold mb-2">নতুন ফসল প্রকাশ করুন</h6>
<?php if ($err): ?><div class="alert alert-danger py-1 small"><?php echo $err; ?></div><?php endif; ?>
<form method="POST"><input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
<div class="row g-1 mb-2"><div class="col-6"><select name="crop_id" class="form-select form-select-sm" required><option value="">ফসল</option><?php foreach ($crops as $c): ?><option value="<?php echo $c['id']; ?>"><?php echo sanitize($c['crop_name']); ?></option><?php endforeach; ?></select></div>
<div class="col-6"><input type="text" name="product_name" class="form-control form-control-sm" required placeholder="পণ্যের নাম"></div></div>
<div class="row g-1 mb-2"><div class="col-6"><input type="number" step="0.5" min="1" name="quantity" class="form-control form-control-sm" required placeholder="পরিমাণ (কেজি)"></div>
<div class="col-6"><input type="number" step="0.5" min="1" name="price_per_kg" class="form-control form-control-sm" required placeholder="দর (টাকা/কেজি)"></div></div>
<div class="row g-1 mb-2"><div class="col-6"><input type="text" name="district" class="form-control form-control-sm" required value="<?php echo sanitize($user['district']); ?>"></div>
<div class="col-6"><input type="text" name="upazila" class="form-control form-control-sm" required value="<?php echo sanitize($user['upazila']); ?>"></div></div>
<div class="mb-2"><input type="date" name="harvest_date" class="form-control form-control-sm" required value="<?php echo date('Y-m-d'); ?>"></div>
<div class="mb-2"><textarea name="description" class="form-control form-control-sm" rows="2" placeholder="বিবরণ..."></textarea></div>
<button type="submit" class="btn btn-agri btn-sm w-100">প্রকাশ করুন</button></form></div></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
