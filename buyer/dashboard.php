<?php
// buyer/dashboard.php - Ultra-compact Buyer Dashboard
$pageTitle = 'ক্রেতা ড্যাশবোর্ড';
require_once __DIR__ . '/../includes/header.php';
require_role('buyer');
$bid = $user['id'];
$reqs = (int)q("SELECT COUNT(*) FROM buyer_requests WHERE buyer_id=$bid")->fetchColumn();
$matches_cnt = (int)q("SELECT COUNT(DISTINCT m.product_id) FROM matches m JOIN buyer_requests r ON m.buyer_request_id=r.id WHERE r.buyer_id=$bid")->fetchColumn();
$orders_cnt = (int)q("SELECT COUNT(*) FROM orders WHERE buyer_id=$bid")->fetchColumn();
$matches = q("SELECT m.*, p.product_name, p.quantity AS avail_qty, p.price_per_kg, c.crop_name, u.name AS f_name FROM matches m JOIN buyer_requests r ON m.buyer_request_id=r.id JOIN products p ON m.product_id=p.id JOIN crops c ON p.crop_id=c.id JOIN users u ON p.farmer_id=u.id WHERE r.buyer_id=$bid ORDER BY m.matching_score DESC LIMIT 5")->fetchAll();
$orders = q("SELECT o.*, COALESCE(p.product_name, g.group_name) AS item_name FROM orders o LEFT JOIN products p ON o.product_id=p.id LEFT JOIN selling_groups g ON o.group_id=g.id WHERE o.buyer_id=$bid ORDER BY o.id DESC LIMIT 5")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h5 class="fw-bold mb-0">ক্রেতা ড্যাশবোর্ড</h5><span class="text-muted small"><?php echo sanitize($user['name']); ?></span></div>
    <div class="d-flex gap-1"><a href="/buyer/create_request.php" class="btn btn-agri btn-sm">চাহিদা দিন</a><a href="/products.php" class="btn btn-outline-secondary btn-sm">ফসল কিনুন</a></div>
</div>
<div class="row g-2 mb-3">
    <div class="col-4"><div class="card p-2 text-center"><span class="small text-muted">আমার চাহিদা</span><h4 class="fw-bold text-info mb-0"><?php echo $reqs; ?></h4></div></div>
    <div class="col-4"><div class="card p-2 text-center"><span class="small text-muted">ম্যাচিং কৃষক</span><h4 class="fw-bold text-primary mb-0"><?php echo $matches_cnt; ?></h4></div></div>
    <div class="col-4"><div class="card p-2 text-center"><span class="small text-muted">আমার অর্ডার</span><h4 class="fw-bold text-success mb-0"><?php echo $orders_cnt; ?></h4></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-7"><div class="card p-3"><div class="d-flex justify-content-between mb-2"><span class="fw-bold small">শীর্ষ ম্যাচিং কৃষক</span><a href="/buyer/matched_farmers.php" class="text-success small">সবগুলো &rarr;</a></div>
        <div class="table-responsive"><table class="table mb-0 small">
            <thead><tr><th>কৃষক ও ফসল</th><th>মজুদ</th><th>দর</th><th>স্কোর</th><th></th></tr></thead>
            <tbody><?php if (empty($matches)): ?><tr><td colspan="5" class="text-center py-3 text-muted">কোনো ম্যাচ নেই।</td></tr><?php else: foreach ($matches as $m): ?>
                <tr><td><strong><?php echo sanitize($m['f_name']); ?></strong><br><span class="text-muted"><?php echo sanitize($m['product_name']); ?></span></td><td><?php echo number_format($m['avail_qty']); ?> কেজি</td><td class="text-success fw-bold"><?php echo format_taka($m['price_per_kg']); ?></td><td><?php echo get_match_badge($m['matching_score']); ?></td><td><a href="/product_details.php?id=<?php echo $m['product_id']; ?>" class="btn btn-outline-agri btn-sm py-0">অর্ডার</a></td></tr>
            <?php endforeach; endif; ?></tbody>
        </table></div>
    </div></div>
    <div class="col-lg-5"><div class="card p-3"><div class="d-flex justify-content-between mb-2"><span class="fw-bold small">আমার সাম্প্রতিক অর্ডার</span><a href="/buyer/orders.php" class="text-success small">সবগুলো &rarr;</a></div>
        <div class="table-responsive"><table class="table mb-0 small">
            <thead><tr><th>অর্ডার</th><th>মূল্য</th><th>অবস্থা</th></tr></thead>
            <tbody><?php if (empty($orders)): ?><tr><td colspan="3" class="text-center py-3 text-muted">কোনো অর্ডার নেই।</td></tr><?php else: foreach ($orders as $o): ?>
                <tr><td><a href="/buyer/order_details.php?id=<?php echo $o['id']; ?>">#<?php echo $o['id']; ?></a> (<?php echo sanitize($o['item_name']); ?>)</td><td class="text-success fw-bold"><?php echo format_taka($o['total_price']); ?></td><td><?php echo get_delivery_status_badge($o['delivery_status']); ?></td></tr>
            <?php endforeach; endif; ?></tbody>
        </table></div>
    </div></div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
