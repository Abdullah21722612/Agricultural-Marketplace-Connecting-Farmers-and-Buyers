<?php
// farmer/orders.php - Compact Farmer Orders
$pageTitle = 'অর্ডারসমূহ';
require_once __DIR__ . '/../includes/header.php';
require_role('farmer');
$orders = q("SELECT o.*, u.name AS b_name, u.phone AS b_phone, COALESCE(p.product_name, g.group_name) AS item_name FROM orders o JOIN users u ON o.buyer_id=u.id LEFT JOIN products p ON o.product_id=p.id LEFT JOIN selling_groups g ON o.group_id=g.id WHERE o.farmer_id=? ORDER BY o.id DESC", [$user['id']])->fetchAll();
?>
<h5 class="fw-bold mb-3">প্রাপ্ত অর্ডারসমূহ</h5>
<div class="card p-3"><div class="table-responsive"><table class="table mb-0 small">
    <thead><tr><th>অর্ডার #</th><th>আইটেম</th><th>ক্রেতা</th><th>পরিমাণ</th><th>মোট মূল্য</th><th>অবস্থা</th><th>ডেলিভারি</th><th>পেমেন্ট</th><th></th></tr></thead>
    <tbody>
        <?php if (empty($orders)): ?><tr><td colspan="9" class="text-center py-4 text-muted">কোনো অর্ডার পাওয়া যায়নি।</td></tr><?php else: foreach ($orders as $o): ?>
            <tr><td><strong>#<?php echo $o['id']; ?></strong></td><td><?php echo sanitize($o['item_name']); ?></td><td><?php echo sanitize($o['b_name']); ?><br><span class="text-muted"><?php echo sanitize($o['b_phone']); ?></span></td><td><strong><?php echo number_format($o['quantity']); ?> কেজি</strong></td><td class="text-success fw-bold"><?php echo format_taka($o['total_price']); ?></td><td><?php echo get_order_status_badge($o['order_status']); ?></td><td><?php echo get_delivery_status_badge($o['delivery_status']); ?></td><td><?php echo get_payment_status_badge($o['payment_status']); ?></td><td><a href="/farmer/order_details.php?id=<?php echo $o['id']; ?>" class="btn btn-outline-agri btn-sm py-0">পরিচালনা</a></td></tr>
        <?php endforeach; endif; ?>
    </tbody>
</table></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
