<?php
// buyer/create_request.php - Ultra-compact Buyer Tender
$pageTitle = 'চাহিদা পোস্ট';
require_once __DIR__ . '/../includes/header.php';
require_role('buyer');
$crops = q("SELECT * FROM crops ORDER BY crop_name ASC")->fetchAll();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cid = (int)$_POST['crop_id']; $q = (float)$_POST['required_quantity']; $p = (float)$_POST['max_price'];
    if (!$cid || $q <= 0 || $p <= 0) { $err = 'সঠিক তথ্য দিন।'; }
    else {
        q("INSERT INTO buyer_requests (buyer_id, crop_id, required_quantity, max_price, district, upazila, delivery_date, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'open', NOW())",
          [$user['id'], $cid, $q, $p, sanitize($_POST['district']), sanitize($_POST['upazila']), sanitize($_POST['delivery_date'])]);
        $rid = $pdo->lastInsertId();
        run_smart_matching_for_request($pdo, $rid);
        header("Location: /buyer/matched_farmers.php?request_id=$rid"); exit;
    }
}
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card p-3">
<h6 class="fw-bold mb-2">নতুন ক্রয়ের চাহিদা জমা দিন (স্মার্ট ম্যাচিং)</h6>
<?php if ($err): ?><div class="alert alert-danger py-1 small"><?php echo $err; ?></div><?php endif; ?>
<form method="POST"><input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
<div class="row g-1 mb-2"><div class="col-6"><select name="crop_id" class="form-select form-select-sm" required><option value="">ফসল</option><?php foreach ($crops as $c): ?><option value="<?php echo $c['id']; ?>"><?php echo sanitize($c['crop_name']); ?></option><?php endforeach; ?></select></div>
<div class="col-6"><input type="number" step="1" min="1" name="required_quantity" class="form-control form-control-sm" required placeholder="পরিমাণ (কেজি)"></div></div>
<div class="row g-1 mb-2"><div class="col-6"><input type="number" step="0.5" min="1" name="max_price" class="form-control form-control-sm" required placeholder="বাজেট (টাকা/কেজি)"></div>
<div class="col-6"><input type="date" name="delivery_date" class="form-control form-control-sm" required value="<?php echo date('Y-m-d', strtotime('+7 days')); ?>"></div></div>
<div class="row g-1 mb-2"><div class="col-6"><input type="text" name="district" class="form-control form-control-sm" required value="<?php echo sanitize($user['district']); ?>"></div>
<div class="col-6"><input type="text" name="upazila" class="form-control form-control-sm" required value="<?php echo sanitize($user['upazila']); ?>"></div></div>
<button type="submit" class="btn btn-agri btn-sm w-100">চাহিদা জমা দিন</button></form></div></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
