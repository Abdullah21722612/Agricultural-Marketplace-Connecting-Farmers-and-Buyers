<?php
// farmer/matches.php - Compact Buyer Matches for Farmer
$pageTitle = 'ম্যাচিং ক্রেতা';
require_once __DIR__ . '/../includes/header.php';
require_role('farmer');
$matches = q("SELECT m.*, r.required_quantity, r.max_price, r.district, r.upazila, r.delivery_date, c.crop_name, u.name AS b_name, u.phone AS b_phone, p.product_name FROM matches m JOIN products p ON m.product_id=p.id JOIN buyer_requests r ON m.buyer_request_id=r.id JOIN crops c ON r.crop_id=c.id JOIN users u ON r.buyer_id=u.id WHERE p.farmer_id=? ORDER BY m.matching_score DESC", [$user['id']])->fetchAll();
?>
<div class="mb-3"><h5 class="fw-bold mb-0">স্মার্ট ক্রেতা ম্যাচিং ফলাফল (১০০ পয়েন্ট)</h5><span class="text-muted small">ফসল (৪০) + পরিমাণ (২৫) + দর (২০) + এলাকা (১৫)</span></div>
<div class="card p-3"><div class="table-responsive"><table class="table mb-0 small">
    <thead><tr><th>স্কোর</th><th>আপনার ফসল</th><th>ক্রেতার তথ্য</th><th>চাহিদা</th><th>বাজেট</th><th>এলাকা</th><th>তারিখ</th></tr></thead>
    <tbody>
        <?php if (empty($matches)): ?><tr><td colspan="7" class="text-center py-4 text-muted">কোনো ক্রেতা ম্যাচ করেনি।</td></tr><?php else: foreach ($matches as $m): ?>
            <tr><td><?php echo get_match_badge($m['matching_score']); ?></td><td><strong><?php echo sanitize($m['product_name']); ?></strong></td><td><?php echo sanitize($m['b_name']); ?><br><span class="text-muted"><?php echo sanitize($m['b_phone']); ?></span></td><td class="text-primary fw-bold"><?php echo number_format($m['required_quantity']); ?> কেজি</td><td class="text-success fw-bold"><?php echo format_taka($m['max_price']); ?></td><td class="small"><?php echo sanitize($m['upazila']); ?></td><td class="text-muted"><?php echo date('d M Y', strtotime($m['delivery_date'])); ?></td></tr>
        <?php endforeach; endif; ?>
    </tbody>
</table></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
