<?php
// farmer/manage_groups.php - Compact Manage Groups
$pageTitle = 'আমার বিক্রয় গ্রুপ';
require_once __DIR__ . '/../includes/header.php';
require_role('farmer');
$fid = $user['id'];
$owned = q("SELECT g.*, c.crop_name FROM selling_groups g JOIN crops c ON g.crop_id=c.id WHERE g.owner_id=? ORDER BY g.id DESC", [$fid])->fetchAll();
$joined = q("SELECT g.*, c.crop_name, gm.contribution_quantity, u.name AS owner_name FROM group_members gm JOIN selling_groups g ON gm.group_id=g.id JOIN crops c ON g.crop_id=c.id JOIN users u ON g.owner_id=u.id WHERE gm.farmer_id=? AND g.owner_id!=? ORDER BY gm.id DESC", [$fid, $fid])->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0">আমার দলগত বিক্রয় গ্রুপ</h5><a href="/farmer/create_group.php" class="btn btn-agri btn-sm">নতুন গ্রুপ</a></div>
<div class="card p-3 mb-3"><h6 class="fw-bold text-success mb-2">আমার গ্রুপ (লিডার)</h6><div class="table-responsive"><table class="table mb-0 small">
    <thead><tr><th>নাম</th><th>ফসল</th><th>সংগ্রহ ও লক্ষ্য (SUM)</th><th>দর</th><th>অবস্থা</th><th></th></tr></thead>
    <tbody>
        <?php if (empty($owned)): ?><tr><td colspan="6" class="text-center py-2 text-muted">কোনো গ্রুপ তৈরি করেননি।</td></tr><?php else: foreach ($owned as $og): $st = get_group_stats($pdo, $og['id']); ?>
            <tr><td><strong><?php echo sanitize($og['group_name']); ?></strong></td><td><?php echo sanitize($og['crop_name']); ?></td><td><?php echo number_format($st['total_contributed']); ?> / <?php echo number_format($og['target_quantity']); ?> কেজি (<?php echo $st['progress_percent']; ?>%)</td><td><?php echo format_taka($og['price_per_kg']); ?></td><td><span class="badge bg-<?php echo $og['status']==='target_reached'?'success':'info text-dark'; ?>"><?php echo $og['status']; ?></span></td><td><a href="/group_details.php?id=<?php echo $og['id']; ?>" class="btn btn-outline-secondary btn-sm py-0">দেখুন</a></td></tr>
        <?php endforeach; endif; ?>
    </tbody>
</table></div></div>
<div class="card p-3"><h6 class="fw-bold text-primary mb-2">যুক্ত থাকা অন্যান্য গ্রুপ</h6><div class="table-responsive"><table class="table mb-0 small">
    <thead><tr><th>নাম ও লিডার</th><th>ফসল</th><th>আমার অবদান</th><th>দর</th><th></th></tr></thead>
    <tbody>
        <?php if (empty($joined)): ?><tr><td colspan="5" class="text-center py-2 text-muted">অন্য কোনো গ্রুপে যুক্ত নেই।</td></tr><?php else: foreach ($joined as $jg): ?>
            <tr><td><?php echo sanitize($jg['group_name']); ?> (<?php echo sanitize($jg['owner_name']); ?>)</td><td><?php echo sanitize($jg['crop_name']); ?></td><td><strong><?php echo number_format($jg['contribution_quantity']); ?> কেজি</strong></td><td><?php echo format_taka($jg['price_per_kg']); ?></td><td><a href="/group_details.php?id=<?php echo $jg['id']; ?>" class="btn btn-outline-secondary btn-sm py-0">দেখুন</a></td></tr>
        <?php endforeach; endif; ?>
    </tbody>
</table></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
