<?php
// farmer/create_group.php - Ultra-compact Create Group
$pageTitle = 'গ্রুপ তৈরি';
require_once __DIR__ . '/../includes/header.php';
require_role('farmer');
$crops = q("SELECT * FROM crops ORDER BY crop_name ASC")->fetchAll();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gn = sanitize($_POST['group_name']); $cid = (int)$_POST['crop_id']; $tgt = (float)$_POST['target_quantity']; $pr = (float)$_POST['price_per_kg'];
    if (!$gn || !$cid || $tgt <= 0 || $pr <= 0) { $err = 'সকল তথ্য পূরণ করুন।'; }
    else {
        q("INSERT INTO selling_groups (owner_id, crop_id, group_name, target_quantity, price_per_kg, district, upazila, description, deadline, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'open', NOW())",
          [$user['id'], $cid, $gn, $tgt, $pr, sanitize($_POST['district']), sanitize($_POST['upazila']), sanitize($_POST['description']??''), sanitize($_POST['deadline'])]);
        header("Location: /group_details.php?id=" . $pdo->lastInsertId()); exit;
    }
}
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card p-3">
<h6 class="fw-bold mb-2">নতুন দলগত বিক্রয় গ্রুপ</h6>
<?php if ($err): ?><div class="alert alert-danger py-1 small"><?php echo $err; ?></div><?php endif; ?>
<form method="POST"><input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
<input type="text" name="group_name" class="form-control form-control-sm mb-2" required placeholder="গ্রুপের নাম">
<div class="row g-1 mb-2"><div class="col-6"><select name="crop_id" class="form-select form-select-sm" required><option value="">ফসল</option><?php foreach ($crops as $c): ?><option value="<?php echo $c['id']; ?>"><?php echo sanitize($c['crop_name']); ?></option><?php endforeach; ?></select></div>
<div class="col-6"><input type="number" step="1" min="10" name="target_quantity" class="form-control form-control-sm" required placeholder="টার্গেট (কেজি)"></div></div>
<div class="row g-1 mb-2"><div class="col-6"><input type="number" step="0.5" min="1" name="price_per_kg" class="form-control form-control-sm" required placeholder="দর (টাকা/কেজি)"></div>
<div class="col-6"><input type="date" name="deadline" class="form-control form-control-sm" required value="<?php echo date('Y-m-d', strtotime('+15 days')); ?>"></div></div>
<div class="row g-1 mb-2"><div class="col-6"><input type="text" name="district" class="form-control form-control-sm" required value="<?php echo sanitize($user['district']); ?>"></div>
<div class="col-6"><input type="text" name="upazila" class="form-control form-control-sm" required value="<?php echo sanitize($user['upazila']); ?>"></div></div>
<textarea name="description" class="form-control form-control-sm mb-2" rows="2" placeholder="বিবরণ..."></textarea>
<button type="submit" class="btn btn-agri btn-sm w-100">চালু করুন</button></form></div></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
