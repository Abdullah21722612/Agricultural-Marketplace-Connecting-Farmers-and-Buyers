<?php
// admin/dashboard.php - Compact Admin Dashboard
$pageTitle = 'অ্যাডমিন ড্যাশবোর্ড';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
$uCnt = (int)q("SELECT COUNT(*) FROM users")->fetchColumn();
$fCnt = (int)q("SELECT COUNT(*) FROM users WHERE role='farmer'")->fetchColumn();
$bCnt = (int)q("SELECT COUNT(*) FROM users WHERE role='buyer'")->fetchColumn();
$pCnt = (int)q("SELECT COUNT(*) FROM products")->fetchColumn();
$gCnt = (int)q("SELECT COUNT(*) FROM selling_groups")->fetchColumn();
$oCnt = (int)q("SELECT COUNT(*) FROM orders")->fetchColumn();
$users = q("SELECT * FROM users ORDER BY id DESC LIMIT 5")->fetchAll();
$orders = q("SELECT o.*, u.name AS b_name, COALESCE(p.product_name, g.group_name) AS item_name FROM orders o JOIN users u ON o.buyer_id=u.id LEFT JOIN products p ON o.product_id=p.id LEFT JOIN selling_groups g ON o.group_id=g.id ORDER BY o.id DESC LIMIT 5")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">অ্যাডমিন কন্ট্রোল প্যানেল</h5>
    <div class="d-flex gap-2"><a href="/admin/crops.php" class="btn btn-agri btn-sm">ফসল ক্যাটাগরি</a><a href="/admin/users.php" class="btn btn-outline-secondary btn-sm">ইউজার তালিকা</a></div>
</div>
<div class="row g-2 mb-3">
    <div class="col-4 col-md-2"><div class="card p-2 text-center"><span class="small text-muted">মোট ইউজার</span><strong class="fs-5"><?php echo $uCnt; ?></strong></div></div>
    <div class="col-4 col-md-2"><div class="card p-2 text-center"><span class="small text-muted">কৃষক</span><strong class="fs-5 text-success"><?php echo $fCnt; ?></strong></div></div>
    <div class="col-4 col-md-2"><div class="card p-2 text-center"><span class="small text-muted">ক্রেতা</span><strong class="fs-5 text-primary"><?php echo $bCnt; ?></strong></div></div>
    <div class="col-4 col-md-2"><div class="card p-2 text-center"><span class="small text-muted">মোট ফসল</span><strong class="fs-5 text-warning"><?php echo $pCnt; ?></strong></div></div>
    <div class="col-4 col-md-2"><div class="card p-2 text-center"><span class="small text-muted">গ্রুপ বিক্রয়</span><strong class="fs-5 text-info"><?php echo $gCnt; ?></strong></div></div>
    <div class="col-4 col-md-2"><div class="card p-2 text-center"><span class="small text-muted">মোট অর্ডার</span><strong class="fs-5"><?php echo $oCnt; ?></strong></div></div>
</div>
<div class="row g-3">
    <div class="col-md-6"><div class="card p-3"><h6 class="fw-bold mb-2">সাম্প্রতিক ইউজার</h6><div class="table-responsive"><table class="table mb-0 small">
        <thead><tr><th>নাম</th><th>ইমেইল</th><th>ভূমিকা</th><th>এলাকা</th></tr></thead>
        <tbody><?php foreach ($users as $u): ?><tr><td><strong><?php echo sanitize($u['name']); ?></strong></td><td><?php echo sanitize($u['email']); ?></td><td><span class="badge bg-secondary"><?php echo $u['role']; ?></span></td><td><?php echo sanitize($u['district']); ?></td></tr><?php endforeach; ?></tbody>
    </table></div></div></div>
    <div class="col-md-6"><div class="card p-3"><h6 class="fw-bold mb-2">সাম্প্রতিক অর্ডার</h6><div class="table-responsive"><table class="table mb-0 small">
        <thead><tr><th>অর্ডার</th><th>ক্রেতা</th><th>মূল্য</th><th>অবস্থা</th></tr></thead>
        <tbody><?php foreach ($orders as $o): ?><tr><td>#<?php echo $o['id']; ?></td><td><?php echo sanitize($o['b_name']); ?></td><td class="text-success fw-bold"><?php echo format_taka($o['total_price']); ?></td><td><?php echo get_order_status_badge($o['order_status']); ?></td></tr><?php endforeach; ?></tbody>
    </table></div></div></div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
