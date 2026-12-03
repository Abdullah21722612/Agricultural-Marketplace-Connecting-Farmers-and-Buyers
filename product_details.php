<?php
// product_details.php - Compact Product Details, Reviews, and Order
require_once __DIR__ . '/includes/header.php';
$pid = (int)($_GET['id'] ?? 0);
$p = q("SELECT p.*, c.crop_name, u.name AS f_name, u.phone AS f_phone FROM products p JOIN crops c ON p.crop_id=c.id JOIN users u ON p.farmer_id=u.id WHERE p.id=?", [$pid])->fetch();
if (!$p) { set_flash('danger', 'পণ্য পাওয়া যায়নি।'); header("Location: /products.php"); exit; }
$pageTitle = $p['product_name'];
$revs = q("SELECT r.*, u.name AS b_name FROM reviews r JOIN users u ON r.buyer_id=u.id WHERE r.farmer_id=? ORDER BY r.id DESC", [$p['farmer_id']])->fetchAll();
$avg = count($revs) ? round(array_sum(array_column($revs, 'rating')) / count($revs), 1) : 0;
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order'])) {
    require_role('buyer');
    $qty = (float)($_POST['quantity'] ?? 0); $loc = sanitize($_POST['delivery_location'] ?? ''); $pay = sanitize($_POST['payment_method'] ?? 'Cash on Delivery');
    if ($qty <= 0 || $qty > (float)$p['quantity'] || !$loc) { $err = 'সঠিক পরিমাণ ও ঠিকানা দিন।'; }
    else {
        $tot = $qty * (float)$p['price_per_kg'];
        $pdo->beginTransaction();
        try {
            q("INSERT INTO orders (buyer_id, farmer_id, product_id, group_id, quantity, price_per_kg, total_price, delivery_location, order_status, delivery_status, payment_method, payment_status, created_at) VALUES (?, ?, ?, NULL, ?, ?, ?, ?, 'Pending', 'Not Started', ?, 'Unpaid', NOW())", [$user['id'], $p['farmer_id'], $pid, $qty, $p['price_per_kg'], $tot, $loc, $pay]);
            $oid = $pdo->lastInsertId();
            $nQty = (float)$p['quantity'] - $qty;
            q("UPDATE products SET quantity=?, status=? WHERE id=?", [$nQty, $nQty <= 0 ? 'sold_out' : 'available', $pid]);
            create_notification($pdo, $p['farmer_id'], "আপনার '{$p['product_name']}' পণ্যের নতুন অর্ডার #$oid (পরিমাণ: $qty কেজি, মোট: ৳$tot)", 'order', $oid);
            create_notification($pdo, $user['id'], "আপনার অর্ডার #$oid সফলভাবে জমা হয়েছে।", 'order', $oid);
            $pdo->commit(); set_flash('success', "অর্ডার সফল হয়েছে! নম্বর: #$oid"); header("Location: /buyer/orders.php"); exit;
        } catch (Exception $e) { $pdo->rollBack(); $err = 'অর্ডার ব্যর্থ হয়েছে।'; }
    }
}
?>
<div class="row g-3">
    <div class="col-lg-7"><div class="card p-4 mb-3">
        <div class="d-flex justify-content-between mb-2"><span class="badge bg-light text-dark border"><?php echo sanitize($p['crop_name']); ?></span><span class="badge bg-<?php echo $p['status']==='available'?'success':'danger'; ?>"><?php echo $p['status']; ?></span></div>
        <h4 class="fw-bold mb-1"><?php echo sanitize($p['product_name']); ?></h4>
        <h4 class="text-success fw-bold mb-3"><?php echo format_taka($p['price_per_kg']); ?><span class="small text-muted fw-normal"> /কেজি</span></h4>
        <p class="text-muted small mb-3"><?php echo nl2br(sanitize($p['description'])); ?></p>
        <div class="row g-2 bg-light p-2 rounded small mb-2">
            <div class="col-6">মজুদ: <strong><?php echo number_format($p['quantity']); ?> কেজি</strong></div><div class="col-6">স্থান: <strong><?php echo sanitize($p['upazila']); ?></strong></div>
            <div class="col-6">তোলার তারিখ: <strong><?php echo date('d M Y', strtotime($p['harvest_date'])); ?></strong></div><div class="col-6">কৃষক: <strong><?php echo sanitize($p['f_name']); ?></strong> (★ <?php echo $avg; ?>/৫)</div>
        </div>
    </div>
    <div class="card p-3"><h6 class="fw-bold mb-2">ক্রেতাদের রিভিউ (<?php echo count($revs); ?>)</h6>
        <?php if (empty($revs)): ?><div class="text-muted small py-2">কোনো রিভিউ নেই।</div><?php else: foreach ($revs as $r): ?>
            <div class="border-bottom pb-2 mb-2 small"><div class="d-flex justify-content-between"><strong><?php echo sanitize($r['b_name']); ?></strong><span class="text-warning">★ <?php echo $r['rating']; ?>/৫</span></div><p class="text-muted mb-0"><?php echo sanitize($r['comment']); ?></p></div>
        <?php endforeach; endif; ?>
    </div></div>
    <div class="col-lg-5"><div class="card p-4 sticky-top" style="top: 80px;"><h5 class="fw-bold mb-3">ফসল অর্ডার করুন</h5>
        <?php if ($err): ?><div class="alert alert-danger py-2 small"><?php echo $err; ?></div><?php endif; ?>
        <?php if ($p['status'] !== 'available' || (float)$p['quantity'] <= 0): ?><div class="alert alert-warning small">পণ্যটির স্টক শেষ।</div>
        <?php elseif (!$user): ?><div class="alert alert-info small">অর্ডার করতে লগইন করুন।</div><a href="/login.php" class="btn btn-agri btn-sm w-100">লগইন</a>
        <?php elseif ($user['role'] !== 'buyer'): ?><div class="alert alert-secondary small">শুধুমাত্র ক্রেতারা অর্ডার করতে পারেন।</div>
        <?php else: ?>
            <form method="POST"><input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>"><input type="hidden" id="unit_price" value="<?php echo $p['price_per_kg']; ?>">
                <div class="mb-2"><label class="small fw-bold">পরিমাণ (কেজি) *</label><input type="number" step="1" min="1" max="<?php echo (float)$p['quantity']; ?>" id="order_quantity" name="quantity" class="form-control form-control-sm" required value="10"></div>
                <div class="mb-2"><label class="small fw-bold">ডেলিভারি ঠিকানা *</label><textarea name="delivery_location" class="form-control form-control-sm" rows="2" required placeholder="ঠিকানা..."></textarea></div>
                <div class="mb-3"><label class="small fw-bold">পেমেন্ট</label><select name="payment_method" class="form-select form-select-sm"><option value="Cash on Delivery">ক্যাশ অন ডেলিভারি</option><option value="Manual Payment">ব্যাংক ট্রান্সফার</option></select></div>
                <div class="bg-light p-2 rounded text-center mb-3"><span class="small text-muted d-block">মোট মূল্য:</span><h4 class="fw-bold text-success mb-0" id="total_price_display">৳0.00</h4></div>
                <button type="submit" name="order" class="btn btn-agri w-100">অর্ডার কনফার্ম করুন</button>
            </form>
        <?php endif; ?>
    </div></div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
