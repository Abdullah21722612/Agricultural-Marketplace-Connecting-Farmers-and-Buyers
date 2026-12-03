<?php
// buyer/order_details.php - Compact Buyer Order Tracking & Stepper
$pageTitle = 'অর্ডার ট্র্যাকিং';
require_once __DIR__ . '/../includes/header.php';
require_role('buyer');
$oid = (int)($_GET['id'] ?? 0);
$ord = q("SELECT o.*, u.name AS s_name, u.phone AS s_phone, COALESCE(p.product_name, g.group_name) AS item_name, (SELECT id FROM reviews r WHERE r.order_id=o.id) as rev_id FROM orders o LEFT JOIN products p ON o.product_id=p.id LEFT JOIN selling_groups g ON o.group_id=g.id LEFT JOIN users u ON o.farmer_id=u.id WHERE o.id=? AND o.buyer_id=?", [$oid, $user['id']])->fetch();
if (!$ord) { set_flash('danger', 'অর্ডার পাওয়া যায়নি।'); header("Location: /buyer/orders.php"); exit; }
$step = ($ord['delivery_status']==='Delivered'||$ord['order_status']==='Completed')?4:(($ord['delivery_status']==='Shipped')?3:(($ord['delivery_status']==='Preparing')?2:1));
?>
<div class="row justify-content-center"><div class="col-md-6"><div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0">অর্ডার ট্র্যাকিং #<?php echo $ord['id']; ?></h5><span class="small text-muted"><?php echo date('d M Y', strtotime($ord['created_at'])); ?></span></div>
    <div class="d-flex justify-content-between text-center small fw-bold mb-3 bg-light p-2 rounded">
        <span class="<?php echo $step>=1?'text-success':'text-muted'; ?>">১. প্লেসড</span><span class="<?php echo $step>=2?'text-success':'text-muted'; ?>">২. প্রস্তুত</span><span class="<?php echo $step>=3?'text-success':'text-muted'; ?>">৩. শিপমেন্ট</span><span class="<?php echo $step>=4?'text-success':'text-muted'; ?>">৪. সম্পন্ন</span>
    </div>
    <table class="table table-bordered small mb-3">
        <tr><th>পণ্য</th><td><?php echo sanitize($ord['item_name']); ?></td></tr><tr><th>পরিমাণ ও দর</th><td><?php echo number_format($ord['quantity']); ?> কেজি @ <?php echo format_taka($ord['price_per_kg']); ?></td></tr>
        <tr><th>মোট মূল্য</th><td class="text-success fw-bold"><?php echo format_taka($ord['total_price']); ?></td></tr>
        <tr><th>কৃষক ও ফোন</th><td><?php echo sanitize($ord['s_name']); ?> (<?php echo sanitize($ord['s_phone']); ?>)</td></tr>
        <tr><th>ঠিকানা</th><td><?php echo nl2br(sanitize($ord['delivery_location'])); ?></td></tr>
    </table>
    <div class="d-flex justify-content-between align-items-center">
        <?php if ($ord['delivery_status'] === 'Delivered' && $ord['order_status'] !== 'Completed'): ?><a href="/buyer/orders.php?action=confirm&order_id=<?php echo $ord['id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('পণ্য গ্রহণ নিশ্চিত করছেন?');">পণ্য প্রাপ্তি নিশ্চিত করুন</a>
        <?php elseif ($ord['order_status'] === 'Completed' && !$ord['rev_id']): ?><a href="/buyer/reviews.php?order_id=<?php echo $ord['id']; ?>" class="btn btn-warning btn-sm text-dark fw-bold">রিভিউ দিন</a><?php endif; ?>
        <a href="/buyer/orders.php" class="btn btn-outline-secondary btn-sm ms-auto">তালিকায় ফিরুন</a>
    </div>
</div></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
