<?php
// farmer/order_details.php - Ultra-compact Order Details & Action
$pageTitle = 'অর্ডার পরিচালনা';
require_once __DIR__ . '/../includes/header.php';
require_role('farmer');
$oid = (int)($_GET['id'] ?? 0);
$ord = q("SELECT o.*, u.name AS b_name, u.phone AS b_phone, COALESCE(p.product_name, g.group_name) AS item_name, p.id AS p_id FROM orders o JOIN users u ON o.buyer_id=u.id LEFT JOIN products p ON o.product_id=p.id LEFT JOIN selling_groups g ON o.group_id=g.id WHERE o.id=? AND o.farmer_id=?", [$oid, $user['id']])->fetch();
if (!$ord) { header("Location: /farmer/orders.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accept']) && $ord['order_status'] === 'Pending') {
        q("UPDATE orders SET order_status='Accepted' WHERE id=?", [$oid]);
        create_notification($pdo, $ord['buyer_id'], "অর্ডার #$oid কৃষক গ্রহণ করেছেন!", 'order_status', $oid);
    } elseif (isset($_POST['reject']) && $ord['order_status'] === 'Pending') {
        q("UPDATE orders SET order_status='Rejected' WHERE id=?", [$oid]);
        if ($ord['p_id']) q("UPDATE products SET quantity=quantity+?, status='available' WHERE id=?", [$ord['quantity'], $ord['p_id']]);
        create_notification($pdo, $ord['buyer_id'], "অর্ডার #$oid বাতিল করা হয়েছে।", 'order_status', $oid);
    } elseif (isset($_POST['delivery']) && in_array($_POST['delivery'], ['Preparing','Shipped','Delivered'])) {
        q("UPDATE orders SET delivery_status=? WHERE id=?", [$_POST['delivery'], $oid]);
        create_notification($pdo, $ord['buyer_id'], "অর্ডার #$oid ডেলিভারি: " . $_POST['delivery'], 'order_status', $oid);
    } elseif (isset($_POST['payment'])) { q("UPDATE orders SET payment_status=? WHERE id=?", [$_POST['payment'], $oid]); }
    header("Location: /farmer/order_details.php?id=$oid"); exit;
}
?>
<div class="row justify-content-center"><div class="col-md-6"><div class="card p-3">
<div class="d-flex justify-content-between mb-2"><h6 class="fw-bold mb-0">অর্ডার #<?php echo $ord['id']; ?></h6><span class="small"><?php echo get_order_status_badge($ord['order_status']); ?></span></div>
<div class="small bg-light p-2 rounded mb-2">
<div>আইটেম: <strong><?php echo sanitize($ord['item_name']); ?></strong> (<?php echo number_format($ord['quantity']); ?> কেজি)</div>
<div>মোট: <strong class="text-success"><?php echo format_taka($ord['total_price']); ?></strong> | ডেলিভারি: <?php echo get_delivery_status_badge($ord['delivery_status']); ?></div>
<div>ক্রেতা: <?php echo sanitize($ord['b_name']); ?> (<?php echo sanitize($ord['b_phone']); ?>) | ঠিকানা: <?php echo sanitize($ord['delivery_location']); ?></div>
</div>
<form method="POST">
<?php if ($ord['order_status'] === 'Pending'): ?>
<div class="d-flex gap-2 mb-2"><button type="submit" name="accept" class="btn btn-success btn-sm w-50">গ্রহণ করুন</button><button type="submit" name="reject" class="btn btn-outline-danger btn-sm w-50" onclick="return confirm('বাতিল করবেন?');">বাতিল</button></div>
<?php elseif ($ord['order_status'] === 'Accepted'): ?>
<div class="input-group input-group-sm mb-2"><label class="input-group-text">ডেলিভারি</label><select name="delivery" class="form-select"><option value="Preparing" <?php echo $ord['delivery_status']==='Preparing'?'selected':''; ?>>Preparing</option><option value="Shipped" <?php echo $ord['delivery_status']==='Shipped'?'selected':''; ?>>Shipped</option><option value="Delivered" <?php echo $ord['delivery_status']==='Delivered'?'selected':''; ?>>Delivered</option></select><button type="submit" class="btn btn-primary">আপডেট</button></div>
<?php endif; ?>
<div class="input-group input-group-sm"><label class="input-group-text">পেমেন্ট</label><select name="payment" class="form-select"><option value="Unpaid" <?php echo $ord['payment_status']==='Unpaid'?'selected':''; ?>>Unpaid</option><option value="Paid" <?php echo $ord['payment_status']==='Paid'?'selected':''; ?>>Paid</option></select><button type="submit" class="btn btn-outline-secondary">সেভ</button></div>
</form></div></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
