<?php
// admin/groups.php - Compact Admin Groups
$pageTitle = 'সকল গ্রুপ';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
if (isset($_GET['toggle'])) {
    $g = q("SELECT status FROM selling_groups WHERE id=?", [(int)$_GET['toggle']])->fetch();
    if ($g) q("UPDATE selling_groups SET status=? WHERE id=?", [$g['status']==='closed'?'open':'closed', (int)$_GET['toggle']]);
    header("Location: /admin/groups.php"); exit;
}
$groups = q("SELECT g.*, c.crop_name, u.name AS owner_name FROM selling_groups g JOIN crops c ON g.crop_id=c.id JOIN users u ON g.owner_id=u.id ORDER BY g.id DESC")->fetchAll();
?>
<h5 class="fw-bold mb-3">সকল দলগত বিক্রয় ক্যাম্পেইন</h5>
<div class="card p-3"><div class="table-responsive"><table class="table mb-0 small">
    <thead><tr><th>#</th><th>নাম</th><th>ফসল</th><th>লিডার</th><th>সংগ্রহ ও লক্ষ্য (SUM)</th><th>দর</th><th>অবস্থা</th><th></th></tr></thead>
    <tbody><?php foreach ($groups as $g): $st = get_group_stats($pdo, $g['id']); ?>
        <tr><td>#<?php echo $g['id']; ?></td><td><strong><?php echo sanitize($g['group_name']); ?></strong></td><td><?php echo sanitize($g['crop_name']); ?></td><td><?php echo sanitize($g['owner_name']); ?></td><td><?php echo number_format($st['total_contributed']); ?> / <?php echo number_format($g['target_quantity']); ?> কেজি (<?php echo $st['progress_percent']; ?>%)</td><td class="text-success fw-bold"><?php echo format_taka($g['price_per_kg']); ?></td><td><span class="badge bg-secondary"><?php echo $g['status']; ?></span></td>
            <td><a href="/group_details.php?id=<?php echo $g['id']; ?>" class="btn btn-sm btn-outline-secondary py-0">দেখুন</a> <a href="/admin/groups.php?toggle=<?php echo $g['id']; ?>" class="btn btn-sm btn-outline-warning py-0">টগল</a></td>
        </tr><?php endforeach; ?>
    </tbody>
</table></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
