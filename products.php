<?php
// products.php - Minimal products browsing
$pageTitle = 'পণ্যসমূহ';
require_once __DIR__ . '/includes/header.php';
$search = sanitize($_GET['search'] ?? ''); $cropId = (int)($_GET['crop_id'] ?? 0); $district = sanitize($_GET['district'] ?? '');
$query = "SELECT p.*, c.crop_name, u.name AS farmer_name FROM products p JOIN crops c ON p.crop_id = c.id JOIN users u ON p.farmer_id = u.id WHERE p.status = 'available' AND p.quantity > 0";
$params = [];
if ($search) { $query .= " AND (p.product_name LIKE ? OR p.description LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($cropId) { $query .= " AND p.crop_id = ?"; $params[] = $cropId; }
if ($district) { $query .= " AND p.district = ?"; $params[] = $district; }
$products = q($query . " ORDER BY p.id DESC", $params)->fetchAll();
$crops = q("SELECT * FROM crops ORDER BY crop_name ASC")->fetchAll();
?>
<div class="card p-3 mb-3"><form method="GET" class="row g-2 align-items-center">
    <div class="col-md-4"><input type="text" name="search" class="form-control form-control-sm" placeholder="পণ্যের নাম খুঁজুন..." value="<?php echo $search; ?>"></div>
    <div class="col-md-3"><select name="crop_id" class="form-select form-select-sm"><option value="">সকল ফসল</option><?php foreach ($crops as $c): ?><option value="<?php echo $c['id']; ?>" <?php echo $cropId==$c['id']?'selected':''; ?>><?php echo sanitize($c['crop_name']); ?></option><?php endforeach; ?></select></div>
    <div class="col-md-3"><select name="district" class="form-select form-select-sm"><option value="">সকল জেলা</option><option value="Dhaka" <?php echo $district==='Dhaka'?'selected':''; ?>>ঢাকা</option><option value="Bogura" <?php echo $district==='Bogura'?'selected':''; ?>>বগুড়া</option><option value="Rajshahi" <?php echo $district==='Rajshahi'?'selected':''; ?>>রাজশাহী</option><option value="Rangpur" <?php echo $district==='Rangpur'?'selected':''; ?>>রংপুর</option></select></div>
    <div class="col-md-2 d-flex gap-1"><button type="submit" class="btn btn-agri btn-sm w-100">ফিল্টার</button><a href="/products.php" class="btn btn-outline-secondary btn-sm">রিসেট</a></div>
</form></div>
<div class="row g-3">
    <?php if (empty($products)): ?><div class="col-12 text-center py-5 text-muted">কোনো ফসল পাওয়া যায়নি।</div><?php else: foreach ($products as $p): ?>
        <div class="col-md-4 col-sm-6"><div class="card p-3 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between mb-2"><span class="badge bg-light text-dark border"><?php echo sanitize($p['crop_name']); ?></span><strong class="text-success"><?php echo format_taka($p['price_per_kg']); ?>/কেজি</strong></div>
            <h6 class="fw-bold mb-1"><?php echo sanitize($p['product_name']); ?></h6>
            <div class="text-muted small mb-3 flex-grow-1"><?php echo sanitize($p['upazila']); ?>, <?php echo sanitize($p['district']); ?><br>মজুদ: <strong><?php echo number_format($p['quantity']); ?> কেজি</strong></div>
            <a href="/product_details.php?id=<?php echo $p['id']; ?>" class="btn btn-outline-agri btn-sm w-100">অর্ডার করুন</a>
        </div></div>
    <?php endforeach; endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
