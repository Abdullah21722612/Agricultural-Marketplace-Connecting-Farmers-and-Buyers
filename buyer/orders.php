<?php
// buyer/orders.php - Ultra-compact Buyer Orders
$pageTitle = 'আমার অর্ডার';
require_once __DIR__ . '/../includes/header.php';
require_role('buyer');
$bid = $user['id'];

if (isset($_GET['a'], $_GET['id'])) {
    $oid = (int)$_GET['id'];
    if ($_GET['a'] === 'confirm') {
        $o = q("SELECT * FROM orders WHERE id=? AND buyer_id=? AND delivery_status='Delivered'", [$oid, $bid])->fetch();
        if ($o) { q("UPDATE orders SET order_status='Completed', payment_status='Paid' WHERE id=?", [$oid]); header("Location: /buyer/reviews.php?order_id=$oid"); exit; }
    } elseif ($_GET['a'] === 'cancel') {
        $o = q("SELECT * FROM orders WHERE id=? AND buyer_id=? AND order_status='Pending'", [$oid, $bid])->fetch();
        if ($o) { q("UPDATE orders SET order_status='Cancelled' WHERE id=?", [$oid]); if ($o['product_id']) q("UPDATE products SET quantity=quantity+?, status='available' WHERE id=?", [$o['quantity'], $o['product_id']]); }
    }
    header("Location: /buyer/orders.php"); exit;
}
$orders = q("SELECT o.*, COALESCE(p.product_name, g.group_name) AS item_name, u.name AS s_name, (SELECT id FROM reviews r WHERE r.order_id=o.id) as rev_id FROM orders o LEFT JOIN products p ON o.product_id=p.id LEFT JOIN selling_groups g ON o.group_id=g.id LEFT JOIN users u ON o.farmer_id=u.id WHERE o.buyer_id=? ORDER BY o.id DESC", [$bid])->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-2"><h6 class="fw-bold mb-0">আমার অর্ডার</h6><a href="/products.php" class="btn btn-agri btn-sm">পণ্য কিনুন</a></div>
<div class="card p-2"><div class="table-responsive"><table class="table mb-0 small">
<tr><th>অর্ডার #</th><th>আইটেম</th><th>সরবরাহকারী</th><th>পরিমাণ</th><th>মোট</th><th>অর্ডার</th><th>ডেলিভারি</th><th></th></tr>
<?php if (empty($orders)): ?><tr><td colspan="8" class="text-center py-3 text-muted">কোনো অর্ডার নেই।</td></tr><?php else: ?>
<?php foreach ($orders as $o): ?>
<tr><td>#<?php echo $o['id']; ?></td><td><?php echo sanitize($o['item_name']); ?></td><td><?php echo sanitize($o['s_name']); ?></td><td><?php echo number_format($o['quantity']); ?> কেজি</td><td class="text-success fw-bold"><?php echo format_taka($o['total_price']); ?></td><td><?php echo get_order_status_badge($o['order_status']); ?></td><td><?php echo get_delivery_status_badge($o['delivery_status']); ?></td>
<td><a href="/buyer/order_details.php?id=<?php echo $o['id']; ?>" class="btn btn-sm btn-outline-secondary py-0">দেখুন</a>
<?php if ($o['delivery_status'] === 'Delivered' && $o['order_status'] !== 'Completed'): ?><a href="/buyer/orders.php?a=confirm&id=<?php echo $o['id']; ?>" class="btn btn-success btn-sm py-0" onclick="return confirm('পণ্য পেয়েছেন?');">গ্রহণ</a><?php endif; ?>
<?php if ($o['order_status'] === 'Completed' && !$o['rev_id']): ?><a href="/buyer/reviews.php?order_id=<?php echo $o['id']; ?>" class="btn btn-warning btn-sm py-0 text-dark">রিভিউ</a><?php endif; ?>
<?php if ($o['order_status'] === 'Pending'): ?><a href="/buyer/orders.php?a=cancel&id=<?php echo $o['id']; ?>" class="btn btn-outline-danger btn-sm py-0" onclick="return confirm('বাতিল?');">বাতিল</a><?php endif; ?>
</td></tr>
<?php endforeach; ?><?php endif; ?></table></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
