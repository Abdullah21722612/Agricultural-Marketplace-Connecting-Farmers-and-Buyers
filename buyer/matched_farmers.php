<?php
// buyer/matched_farmers.php - Compact Matched Farmers View
$pageTitle = 'ম্যাচিং কৃষক';
require_once __DIR__ . '/../includes/header.php';
require_role('buyer');
$bid = $user['id']; $rid = (int)($_GET['request_id'] ?? 0);
$sql = "SELECT m.*, r.required_quantity, r.max_price, p.product_name, p.quantity AS avail_qty, p.price_per_kg, p.district, p.upazila, c.crop_name, u.name AS f_name, u.phone AS f_phone FROM matches m JOIN buyer_requests r ON m.buyer_request_id=r.id JOIN products p ON m.product_id=p.id JOIN crops c ON p.crop_id=c.id JOIN users u ON p.farmer_id=u.id WHERE r.buyer_id=? AND p.status='available' AND p.quantity>0" . ($rid ? " AND r.id=?" : "") . " ORDER BY m.matching_score DESC";
$matches = q($sql, $rid ? [$bid, $rid] : [$bid])->fetchAll();
$reqs = q("SELECT id, crop_id, (SELECT crop_name FROM crops WHERE id=crop_id) as cname FROM buyer_requests WHERE buyer_id=? AND status='open'", [$bid])->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0">স্মার্ট ম্যাচিং কৃষক তালিকা</h5>
    <?php if ($reqs): ?><form method="GET"><select name="request_id" class="form-select form-select-sm" onchange="this.form.submit()"><option value="0">সকল চাহিদা</option><?php foreach ($reqs as $rq): ?><option value="<?php echo $rq['id']; ?>" <?php echo $rid==$rq['id']?'selected':''; ?>>#<?php echo $rq['id']; ?> (<?php echo $rq['cname']; ?>)</option><?php endforeach; ?></select></form><?php endif; ?>
</div>
<div class="card p-3"><div class="table-responsive"><table class="table mb-0 small">
    <thead><tr><th>ম্যাচিং</th><th>কৃষক ও যোগাযোগ</th><th>ফসল</th><th>মজুদ</th><th>দর</th><th>বাজেট</th><th></th></tr></thead>
    <tbody>
        <?php if (empty($matches)): ?><tr><td colspan="7" class="text-center py-4 text-muted">কোনো কৃষক ম্যাচ করেনি।</td></tr><?php else: ?>
            <?php foreach ($matches as $m): ?><tr>
                <td><?php echo get_match_badge($m['matching_score']); ?></td>
                <td><strong><?php echo sanitize($m['f_name']); ?></strong><br><span class="text-muted"><?php echo sanitize($m['f_phone']); ?> (<?php echo sanitize($m['upazila']); ?>)</span></td>
                <td><?php echo sanitize($m['product_name']); ?></td><td><strong><?php echo number_format($m['avail_qty']); ?> কেজি</strong></td>
                <td class="text-success fw-bold"><?php echo format_taka($m['price_per_kg']); ?></td><td class="text-muted"><?php echo format_taka($m['max_price']); ?></td>
                <td><a href="/product_details.php?id=<?php echo $m['product_id']; ?>" class="btn btn-agri btn-sm py-0">অর্ডার</a></td>
            </tr><?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
