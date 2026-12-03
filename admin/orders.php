<?php
// admin/orders.php - Compact Admin Orders
$pageTitle = 'সকল অর্ডার';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
$orders = q("SELECT o.*, u1.name AS b_name, u2.name AS s_name, COALESCE(p.product_name, g.group_name) AS item_name FROM orders o JOIN users u1 ON o.buyer_id=u1.id LEFT JOIN users u2 ON o.farmer_id=u2.id LEFT JOIN products p ON o.product_id=p.id LEFT JOIN selling_groups g ON o.group_id=g.id ORDER BY o.id DESC")->fetchAll();
?>
<h5 class="fw-bold mb-3">সকল অর্ডার তদারকি</h5>
<div class="card p-3"><div class="table-responsive"><table class="table mb-0 small">
    <thead><tr><th>অর্ডার #</th><th>আইটেম</th><th>ক্রেতা</th><th>কৃষক</th><th>পরিমাণ</th><th>মোট মূল্য</th><th>অর্ডার</th><th>ডেলিভারি</th><th>পেমেন্ট</th></tr></thead>
    <tbody><?php foreach ($orders as $o): ?>
        <tr><td><strong>#<?php echo $o['id']; ?></strong></td><td><?php echo sanitize($o['item_name']); ?></td><td><?php echo sanitize($o['b_name']); ?></td><td><?php echo sanitize($o['s_name']); ?></td><td><strong><?php echo number_format($o['quantity']); ?> কেজি</strong></td><td class="text-success fw-bold"><?php echo format_taka($o['total_price']); ?></td><td><?php echo get_order_status_badge($o['order_status']); ?></td><td><?php echo get_delivery_status_badge($o['delivery_status']); ?></td><td><?php echo get_payment_status_badge($o['payment_status']); ?></td></tr>
    <?php endforeach; ?></tbody>
</table></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
