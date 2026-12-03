<?php
// buyer/reviews.php - Compact Buyer Reviews & Rating
$pageTitle = 'রিভিউ প্রদান';
require_once __DIR__ . '/../includes/header.php';
require_role('buyer');
$bid = $user['id']; $oid = (int)($_GET['order_id'] ?? 0); $ord = null;
if ($oid) {
    $ord = q("SELECT o.*, u.name AS f_name, COALESCE(p.product_name, g.group_name) AS item_name FROM orders o LEFT JOIN products p ON o.product_id=p.id LEFT JOIN selling_groups g ON o.group_id=g.id JOIN users u ON o.farmer_id=u.id WHERE o.id=? AND o.buyer_id=? AND o.order_status='Completed'", [$oid, $bid])->fetch();
    if ($ord && q("SELECT id FROM reviews WHERE order_id=?", [$oid])->fetch()) $ord = null;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $soid = (int)$_POST['order_id']; $fid = (int)$_POST['farmer_id']; $rat = (int)($_POST['rating'] ?? 5); $cmt = sanitize($_POST['comment'] ?? '');
    if (!q("SELECT id FROM reviews WHERE order_id=?", [$soid])->fetch()) {
        q("INSERT INTO reviews (order_id, buyer_id, farmer_id, rating, comment, created_at) VALUES (?, ?, ?, ?, ?, NOW())", [$soid, $bid, $fid, $rat, $cmt]);
        create_notification($pdo, $fid, "ক্রেতা {$user['name']} আপনাকে {$rat}★ রিভিউ দিয়েছেন!", 'review', $soid);
        set_flash('success', 'রিভিউ সফলভাবে জমা নেওয়া হয়েছে!'); header("Location: /buyer/reviews.php"); exit;
    }
}
$revs = q("SELECT r.*, u.name AS f_name FROM reviews r JOIN users u ON r.farmer_id=u.id WHERE r.buyer_id=? ORDER BY r.id DESC", [$bid])->fetchAll();
?>
<div class="row justify-content-center"><div class="col-md-6">
    <?php if ($ord): ?>
        <div class="card p-3 mb-3"><h6 class="fw-bold">অর্ডার #<?php echo $ord['id']; ?> রিভিউ (<?php echo sanitize($ord['f_name']); ?> - <?php echo sanitize($ord['item_name']); ?>)</h6>
            <form method="POST"><input type="hidden" name="order_id" value="<?php echo $ord['id']; ?>"><input type="hidden" name="farmer_id" value="<?php echo $ord['farmer_id']; ?>">
                <div class="mb-2"><label class="small fw-bold">রেটিং</label><select name="rating" class="form-select form-select-sm text-warning fw-bold"><option value="5">★★★★★ ৫ স্টার</option><option value="4">★★★★☆ ৪ স্টার</option><option value="3">★★★☆☆ ৩ স্টার</option><option value="2">★★☆☆☆ ২ স্টার</option><option value="1">★☆☆☆☆ ১ স্টার</option></select></div>
                <div class="mb-2"><label class="small fw-bold">মন্তব্য</label><textarea name="comment" class="form-control form-control-sm" rows="2" placeholder="ফসলের মান ও অভিজ্ঞতা..."></textarea></div>
                <button type="submit" name="submit_review" class="btn btn-warning btn-sm w-100 fw-bold">রিভিউ দিন</button>
            </form>
        </div>
    <?php endif; ?>
    <div class="card p-3"><h6 class="fw-bold mb-2">আমার পূর্ববর্তী রিভিউসমূহ</h6>
        <?php if (empty($revs)): ?><div class="text-center text-muted small py-3">কোনো রিভিউ নেই।</div><?php else: ?>
            <?php foreach ($revs as $r): ?><div class="border-bottom pb-2 mb-2 small"><div class="d-flex justify-content-between"><strong>কৃষক: <?php echo sanitize($r['f_name']); ?></strong><span class="text-warning">★ <?php echo $r['rating']; ?>/৫</span></div><p class="text-muted mb-0"><?php echo sanitize($r['comment']); ?></p></div><?php endforeach; ?>
        <?php endif; ?>
    </div>
</div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
