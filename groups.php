<?php
// groups.php - Minimal group selling list
$pageTitle = 'দলগত বিক্রয়';
require_once __DIR__ . '/includes/header.php';
$cropId = (int)($_GET['crop_id'] ?? 0);
$query = "SELECT g.*, c.crop_name, u.name AS owner_name FROM selling_groups g JOIN crops c ON g.crop_id = c.id JOIN users u ON g.owner_id = u.id WHERE g.status IN ('open', 'target_reached')" . ($cropId ? " AND g.crop_id = ?" : "") . " ORDER BY g.id DESC";
$groups = q($query, $cropId ? [$cropId] : [])->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h5 class="fw-bold mb-0">দলগত বিক্রয় ক্যাম্পেইন (Group Selling)</h5><span class="text-muted small">একাধিক কৃষক মিলে বড় পাইকারি অর্ডারে যৌথ সরবরাহ</span></div>
    <?php if ($user && $user['role'] === 'farmer'): ?><a href="/farmer/create_group.php" class="btn btn-agri btn-sm">গ্রুপ তৈরি করুন</a><?php endif; ?>
</div>
<div class="row g-3">
    <?php if (empty($groups)): ?><div class="col-12 text-center py-5 text-muted">কোনো গ্রুপ ক্যাম্পেইন পাওয়া যায়নি।</div><?php else: foreach ($groups as $g): $stats = get_group_stats($pdo, $g['id']); ?>
        <div class="col-md-6"><div class="card p-3 h-100">
            <div class="d-flex justify-content-between mb-2"><span class="badge bg-light text-dark border"><?php echo sanitize($g['crop_name']); ?></span><strong class="text-success"><?php echo format_taka($g['price_per_kg']); ?>/কেজি</strong></div>
            <h6 class="fw-bold mb-1"><?php echo sanitize($g['group_name']); ?></h6>
            <div class="progress my-2" style="height: 6px;"><div class="progress-bar bg-success" style="width: <?php echo $stats['progress_percent']; ?>%"></div></div>
            <div class="d-flex justify-content-between small text-muted mb-3"><span>সংগৃহীত: <?php echo number_format($stats['total_contributed']); ?> / <?php echo number_format($g['target_quantity']); ?> কেজি</span><span><?php echo $stats['progress_percent']; ?>%</span></div>
            <a href="/group_details.php?id=<?php echo $g['id']; ?>" class="btn btn-outline-agri btn-sm w-100">বিস্তারিত ও অর্ডার</a>
        </div></div>
    <?php endforeach; endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
