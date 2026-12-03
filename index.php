<?php
// index.php - Ultra-compact Homepage
$pageTitle = 'হোম';
require_once __DIR__ . '/includes/header.php';
$products = q("SELECT p.*, c.crop_name, u.name AS f_name FROM products p JOIN crops c ON p.crop_id=c.id JOIN users u ON p.farmer_id=u.id WHERE p.status='available' AND p.quantity>0 ORDER BY p.id DESC LIMIT 6")->fetchAll();
$groups = q("SELECT g.*, c.crop_name FROM selling_groups g JOIN crops c ON g.crop_id=c.id WHERE g.status IN ('open', 'target_reached') ORDER BY g.id DESC LIMIT 2")->fetchAll();
?>
<div class="p-4 mb-4 bg-white border rounded text-center">
    <h3 class="fw-bold text-success mb-2">কৃষক ও পাইকারি ক্রেতার সরাসরি ডিজিটাল বাজার</h3>
    <p class="text-muted small mb-3">মধ্যস্বত্বভোগী ছাড়া ন্যায্যমূল্যে ফসল ক্রয়-বিক্রয় ও দলগত সরবরাহের স্মার্ট সমাধান।</p>
    <div class="d-flex justify-content-center gap-2"><a href="/products.php" class="btn btn-agri btn-sm">পণ্য ব্রাউজ করুন</a><a href="/groups.php" class="btn btn-outline-agri btn-sm">দলগত বিক্রয়</a></div>
</div>
<div class="row g-2 mb-4 text-center">
    <div class="col-4"><div class="card p-2"><h6 class="fw-bold mb-1 text-success">স্মার্ট ম্যাচিং</h6><span class="small text-muted">১০০ পয়েন্ট রুলস অ্যালগরিদম</span></div></div>
    <div class="col-4"><div class="card p-2"><h6 class="fw-bold mb-1 text-primary">দলগত বিক্রয়</h6><span class="small text-muted">সমবায়ে বৃহৎ ফসল সরবরাহ</span></div></div>
    <div class="col-4"><div class="card p-2"><h6 class="fw-bold mb-1 text-warning">অর্ডার ট্র্যাকিং</h6><span class="small text-muted">ডেলিভারি ও ৫★ রিভিউ</span></div></div>
</div>
<div class="d-flex justify-content-between align-items-center mb-2"><h6 class="fw-bold mb-0">তাজা কৃষিপণ্য</h6><a href="/products.php" class="text-success small fw-bold">সবগুলো &rarr;</a></div>
<div class="row g-3 mb-4">
    <?php foreach ($products as $p): ?>
        <div class="col-md-4 col-sm-6"><div class="card p-3 h-100 d-flex flex-column">
            <div class="d-flex justify-content-between mb-1"><span class="badge bg-light text-dark border"><?php echo sanitize($p['crop_name']); ?></span><strong class="text-success small"><?php echo format_taka($p['price_per_kg']); ?>/কেজি</strong></div>
            <h6 class="fw-bold mb-1"><?php echo sanitize($p['product_name']); ?></h6>
            <div class="text-muted small mb-2 flex-grow-1"><?php echo sanitize($p['upazila']); ?> | মজুদ: <?php echo number_format($p['quantity']); ?> কেজি</div>
            <a href="/product_details.php?id=<?php echo $p['id']; ?>" class="btn btn-outline-agri btn-sm w-100 py-1">অর্ডার করুন</a>
        </div></div>
    <?php endforeach; ?>
</div>
<?php if (!empty($groups)): ?>
    <div class="d-flex justify-content-between align-items-center mb-2"><h6 class="fw-bold mb-0">চলমান দলগত বিক্রয়</h6><a href="/groups.php" class="text-success small fw-bold">সবগুলো &rarr;</a></div>
    <div class="row g-3">
        <?php foreach ($groups as $g): $st = get_group_stats($pdo, $g['id']); ?>
            <div class="col-md-6"><div class="card p-3">
                <div class="d-flex justify-content-between mb-1"><strong><?php echo sanitize($g['group_name']); ?></strong><span class="text-success fw-bold small"><?php echo format_taka($g['price_per_kg']); ?>/কেজি</span></div>
                <div class="progress my-1" style="height: 6px;"><div class="progress-bar bg-success" style="width: <?php echo $st['progress_percent']; ?>%"></div></div>
                <div class="d-flex justify-content-between small text-muted mb-2"><span>সংগ্রহ: <?php echo number_format($st['total_contributed']); ?> / <?php echo number_format($g['target_quantity']); ?> কেজি</span><span><?php echo $st['progress_percent']; ?>%</span></div>
                <a href="/group_details.php?id=<?php echo $g['id']; ?>" class="btn btn-outline-secondary btn-sm py-1">বাল্ক অর্ডার</a>
            </div></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
