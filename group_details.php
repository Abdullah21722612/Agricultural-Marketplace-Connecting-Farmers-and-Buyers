<?php
// group_details.php - Compact Group Details, Contribution & Bulk Order
require_once __DIR__ . '/includes/header.php';
$gid = (int)($_GET['id'] ?? 0);
$st = get_group_stats($pdo, $gid);
if (!$st || !$st['group']) { set_flash('danger', 'গ্রুপ পাওয়া যায়নি।'); header("Location: /groups.php"); exit; }
$g = $st['group']; $pageTitle = $g['group_name'];
$members = q("SELECT m.*, u.name AS f_name, p.product_name FROM group_members m JOIN users u ON m.farmer_id=u.id JOIN products p ON m.product_id=p.id WHERE m.group_id=? ORDER BY m.id ASC", [$gid])->fetchAll();
$err = '';
// Join Group (Farmer)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['join'])) {
    require_role('farmer');
    $pid = (int)($_POST['product_id'] ?? 0); $cQty = (float)($_POST['contribution_quantity'] ?? 0);
    $prod = q("SELECT * FROM products WHERE id=? AND farmer_id=? AND crop_id=? AND status='available'", [$pid, $user['id'], $g['crop_id']])->fetch();
    if (!$prod || $cQty <= 0 || $cQty > (float)$prod['quantity']) { $err = 'সঠিক পণ্য ও পরিমাণ নির্বাচন করুন।'; }
    elseif (q("SELECT id FROM group_members WHERE group_id=? AND farmer_id=? AND product_id=?", [$gid, $user['id'], $pid])->fetch()) { $err = 'ইতিমধ্যে যুক্ত আছেন।'; }
    else {
        $pdo->beginTransaction();
        try {
            q("INSERT INTO group_members (group_id, farmer_id, product_id, contribution_quantity, joined_at) VALUES (?, ?, ?, ?, NOW())", [$gid, $user['id'], $pid, $cQty]);
            $nQty = (float)$prod['quantity'] - $cQty;
            q("UPDATE products SET quantity=?, status=? WHERE id=?", [$nQty, $nQty <= 0 ? 'sold_out' : 'available', $pid]);
            create_notification($pdo, $g['owner_id'], "কৃষক {$user['name']} গ্রুপে $cQty কেজি ফসল যোগ করেছেন।", 'group', $gid);
            $pdo->commit(); set_flash('success', 'ফসল গ্রুপে জমা হয়েছে!'); header("Location: /group_details.php?id=$gid"); exit;
        } catch (Exception $e) { $pdo->rollBack(); $err = 'যোগদান ব্যর্থ হয়েছে।'; }
    }
}
// Bulk Order (Buyer)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_order'])) {
    require_role('buyer');
    $bQty = (float)($_POST['quantity'] ?? 0); $loc = sanitize($_POST['delivery_location'] ?? ''); $pay = sanitize($_POST['payment_method'] ?? 'Cash on Delivery');
    if ($bQty <= 0 || $bQty > $st['total_contributed'] || !$loc) { $err = 'সঠিক পরিমাণ ও ঠিকানা দিন।'; }
    else {
        $tot = $bQty * (float)$g['price_per_kg'];
        $pdo->beginTransaction();
        try {
            q("INSERT INTO orders (buyer_id, farmer_id, product_id, group_id, quantity, price_per_kg, total_price, delivery_location, order_status, delivery_status, payment_method, payment_status, created_at) VALUES (?, ?, NULL, ?, ?, ?, ?, ?, 'Pending', 'Not Started', ?, 'Unpaid', NOW())", [$user['id'], $g['owner_id'], $gid, $bQty, $g['price_per_kg'], $tot, $loc, $pay]);
            $bOid = $pdo->lastInsertId();
            create_notification($pdo, $g['owner_id'], "আপনার গ্রুপে বাল্ক অর্ডার #$bOid (পরিমাণ: $bQty কেজি, মোট: ৳$tot)", 'order', $bOid);
            foreach ($members as $m) { if ($m['farmer_id'] != $g['owner_id']) create_notification($pdo, $m['farmer_id'], "গ্রুপ '{$g['group_name']}' এ নতুন বাল্ক অর্ডার এসেছে!", 'group', $bOid); }
            $pdo->commit(); set_flash('success', "বাল্ক অর্ডার সফল হয়েছে! #$bOid"); header("Location: /buyer/orders.php"); exit;
        } catch (Exception $e) { $pdo->rollBack(); $err = 'অর্ডার ব্যর্থ হয়েছে।'; }
    }
}
$eligible = ($user && $user['role'] === 'farmer') ? q("SELECT * FROM products WHERE farmer_id=? AND crop_id=? AND status='available' AND quantity>0", [$user['id'], $g['crop_id']])->fetchAll() : [];
?>
<div class="row g-3">
    <div class="col-lg-7"><div class="card p-4 mb-3">
        <div class="d-flex justify-content-between mb-2"><span class="badge bg-light text-dark border"><?php echo sanitize($g['crop_name']); ?></span><span class="badge bg-<?php echo $st['is_target_reached']?'success':'info text-dark'; ?>"><?php echo $g['status']; ?></span></div>
        <h4 class="fw-bold mb-1"><?php echo sanitize($g['group_name']); ?></h4>
        <p class="text-muted small mb-3"><?php echo nl2br(sanitize($g['description'])); ?></p>
        <div class="bg-light p-3 rounded mb-3">
            <div class="d-flex justify-content-between small fw-bold mb-1"><span>সংগ্রহ: <?php echo number_format($st['total_contributed']); ?> কেজি</span><span>টার্গেট: <?php echo number_format($g['target_quantity']); ?> কেজি (<?php echo $st['progress_percent']; ?>%)</span></div>
            <div class="progress my-1" style="height: 8px;"><div class="progress-bar bg-success" style="width: <?php echo $st['progress_percent']; ?>%"></div></div>
            <div class="d-flex justify-content-between small text-muted"><span>দর: <strong class="text-success"><?php echo format_taka($g['price_per_kg']); ?>/কেজি</strong></span><span>লিডার: <strong><?php echo sanitize($g['owner_name']); ?></strong> (<?php echo sanitize($g['owner_phone']); ?>)</span></div>
        </div>
        <h6 class="fw-bold mb-2">অংশগ্রহণকারী কৃষক (<?php echo $st['total_farmers']; ?> জন)</h6>
        <div class="table-responsive"><table class="table mb-0 small">
            <thead><tr><th>কৃষক</th><th>পণ্য</th><th>অবদান (SUM)</th></tr></thead>
            <tbody><?php foreach ($members as $m): ?><tr><td><?php echo sanitize($m['f_name']); ?></td><td><?php echo sanitize($m['product_name']); ?></td><td class="fw-bold text-success"><?php echo number_format($m['contribution_quantity']); ?> কেজি</td></tr><?php endforeach; ?></tbody>
        </table></div>
    </div></div>
    <div class="col-lg-5">
        <?php if ($err): ?><div class="alert alert-danger py-2 small"><?php echo $err; ?></div><?php endif; ?>
        <?php if ($user && $user['role'] === 'farmer'): ?>
            <div class="card p-3 mb-3"><h6 class="fw-bold mb-2 text-success">গ্রুপে নিজের ফসল যোগ করুন</h6>
                <?php if (empty($eligible)): ?><div class="text-muted small">এই ফসলের কোনো মজুদ নেই।</div><?php else: ?>
                    <form method="POST"><input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        <div class="mb-2"><label class="small fw-bold">পণ্য</label><select name="product_id" class="form-select form-select-sm" required><?php foreach ($eligible as $ep): ?><option value="<?php echo $ep['id']; ?>"><?php echo sanitize($ep['product_name']); ?> (মজুদ: <?php echo number_format($ep['quantity']); ?> কেজি)</option><?php endforeach; ?></select></div>
                        <div class="mb-3"><label class="small fw-bold">অবদানের পরিমাণ (কেজি)</label><input type="number" step="1" min="1" name="contribution_quantity" class="form-control form-control-sm" required placeholder="উদা: ৫০০"></div>
                        <button type="submit" name="join" class="btn btn-agri btn-sm w-100">অবদান জমা দিন</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="card p-3"><h6 class="fw-bold mb-2 text-primary">পাইকারি (বাল্ক) অর্ডার করুন</h6>
            <?php if ($st['total_contributed'] <= 0): ?><div class="text-muted small">গ্রুপে ফসল সংগ্রহ এখনো সম্পন্ন হয়নি।</div>
            <?php elseif (!$user || $user['role'] !== 'buyer'): ?><div class="text-muted small mb-2">বাল্ক অর্ডার করতে ক্রেতা হিসেবে লগইন করুন।</div><?php if (!$user): ?><a href="/login.php" class="btn btn-agri btn-sm w-100">লগইন</a><?php endif; ?>
            <?php else: ?>
                <form method="POST"><input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>"><input type="hidden" id="unit_price" value="<?php echo $g['price_per_kg']; ?>">
                    <div class="mb-2"><label class="small fw-bold">পরিমাণ (কেজি) * [মজুদ: <?php echo number_format($st['total_contributed']); ?>]</label><input type="number" step="1" min="1" max="<?php echo $st['total_contributed']; ?>" id="order_quantity" name="quantity" class="form-control form-control-sm" required placeholder="উদা: ১০০০"></div>
                    <div class="mb-2"><label class="small fw-bold">ডেলিভারি ঠিকানা *</label><textarea name="delivery_location" class="form-control form-control-sm" rows="2" required placeholder="আড়ৎ বা দোকানের ঠিকানা..."></textarea></div>
                    <div class="bg-light p-2 rounded text-center mb-3"><span class="small text-muted d-block">সর্বমোট পাইকারি মূল্য:</span><h4 class="fw-bold text-primary mb-0" id="total_price_display">৳0.00</h4></div>
                    <button type="submit" name="bulk_order" class="btn btn-primary btn-sm w-100">বাল্ক অর্ডার কনফার্ম করুন</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
