<?php
// farmer/dashboard.php - Ultra-compact Farmer Dashboard
$pageTitle = 'কৃষক ড্যাশবোর্ড';
require_once __DIR__ . '/../includes/header.php';
require_role('farmer');
$fid = $user['id'];
$prods = (int)q("SELECT COUNT(*) FROM products WHERE farmer_id=$fid")->fetchColumn();
$matches_cnt = (int)q("SELECT COUNT(*) FROM matches m JOIN products p ON m.product_id=p.id WHERE p.farmer_id=$fid")->fetchColumn();
$orders_cnt = (int)q("SELECT COUNT(*) FROM orders WHERE farmer_id=$fid")->fetchColumn();
$matches = q("SELECT m.*, r.required_quantity, r.max_price, c.crop_name, u.name AS b_name, u.phone AS b_phone, p.product_name FROM matches m JOIN products p ON m.product_id=p.id JOIN buyer_requests r ON m.buyer_request_id=r.id JOIN crops c ON r.crop_id=c.id JOIN users u ON r.buyer_id=u.id WHERE p.farmer_id=$fid ORDER BY m.matching_score DESC LIMIT 5")->fetchAll();
$orders = q("SELECT o.*, u.name AS b_name, COALESCE(p.product_name, g.group_name) AS item_name FROM orders o JOIN users u ON o.buyer_id=u.id LEFT JOIN products p ON o.product_id=p.id LEFT JOIN selling_groups g ON o.group_id=g.id WHERE o.farmer_id=$fid ORDER BY o.id DESC LIMIT 5")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h5 class="fw-bold mb-0">কৃষক ড্যাশবোর্ড</h5><span class="text-muted small"><?php echo sanitize($user['name']); ?> (<?php echo sanitize($user['upazila']); ?>)</span></div>
    <div class="d-flex gap-1"><a href="/farmer/add_product.php" class="btn btn-agri btn-sm">ফসল যোগ</a><a href="/farmer/manage_products.php" class="btn btn-outline-secondary btn-sm">তালিকা</a></div>
</div>
<div class="row g-2 mb-3">
    <div class="col-4"><div class="card p-2 text-center"><span class="small text-muted">আমার ফসল</span><h4 class="fw-bold text-success mb-0"><?php echo $prods; ?></h4></div></div>
    <div class="col-4"><div class="card p-2 text-center"><span class="small text-muted">ক্রেতা ম্যাচ</span><h4 class="fw-bold text-primary mb-0"><?php echo $matches_cnt; ?></h4></div></div>
    <div class="col-4"><div class="card p-2 text-center"><span class="small text-muted">মোট অর্ডার</span><h4 class="fw-bold text-warning mb-0"><?php echo $orders_cnt; ?></h4></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-7"><div class="card p-3"><div class="d-flex justify-content-between mb-2"><span class="fw-bold small">স্মার্ট ক্রেতা ম্যাচিং</span><a href="/farmer/matches.php" class="text-success small">সবগুলো &rarr;</a></div>
        <div class="table-responsive"><table class="table mb-0 small">
            <thead><tr><th>ক্রেতা</th><th>ফসল ও চাহিদা</th><th>বাজেট</th><th>স্কোর</th></tr></thead>
            <tbody><?php if (empty($matches)): ?><tr><td colspan="4" class="text-center py-3 text-muted">কোনো ম্যাচ নেই।</td></tr><?php else: foreach ($matches as $m): ?>
                <tr><td><strong><?php echo sanitize($m['b_name']); ?></strong><br><span class="text-muted"><?php echo sanitize($m['b_phone']); ?></span></td><td><?php echo sanitize($m['crop_name']); ?> (<?php echo number_format($m['required_quantity']); ?> কেজি)</td><td><?php echo format_taka($m['max_price']); ?></td><td><?php echo get_match_badge($m['matching_score']); ?></td></tr>
            <?php endforeach; endif; ?></tbody>
        </table></div>
    </div></div>
    <div class="col-lg-5"><div class="card p-3"><div class="d-flex justify-content-between mb-2"><span class="fw-bold small">সাম্প্রতিক অর্ডার</span><a href="/farmer/orders.php" class="text-success small">সবগুলো &rarr;</a></div>
        <div class="table-responsive"><table class="table mb-0 small">
            <thead><tr><th>অর্ডার</th><th>ক্রেতা</th><th>মূল্য</th><th>অবস্থা</th></tr></thead>
            <tbody><?php if (empty($orders)): ?><tr><td colspan="4" class="text-center py-3 text-muted">কোনো অর্ডার নেই।</td></tr><?php else: foreach ($orders as $o): ?>
                <tr><td><a href="/farmer/order_details.php?id=<?php echo $o['id']; ?>">#<?php echo $o['id']; ?></a></td><td><?php echo sanitize($o['b_name']); ?></td><td class="text-success fw-bold"><?php echo format_taka($o['total_price']); ?></td><td><?php echo get_order_status_badge($o['order_status']); ?></td></tr>
            <?php endforeach; endif; ?></tbody>
        </table></div>
    </div></div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
