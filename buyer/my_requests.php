<?php
// buyer/my_requests.php - Compact Buyer Requests List
$pageTitle = 'আমার চাহিদাসমূহ';
require_once __DIR__ . '/../includes/header.php';
require_role('buyer');
$bid = $user['id'];
if (isset($_GET['cancel'])) { q("UPDATE buyer_requests SET status='cancelled' WHERE id=? AND buyer_id=?", [(int)$_GET['cancel'], $bid]); header("Location: /buyer/my_requests.php"); exit; }
$reqs = q("SELECT r.*, c.crop_name, (SELECT COUNT(*) FROM matches m WHERE m.buyer_request_id=r.id) AS m_cnt FROM buyer_requests r JOIN crops c ON r.crop_id=c.id WHERE r.buyer_id=? ORDER BY r.id DESC", [$bid])->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0">আমার চাহিদাপত্র</h5><a href="/buyer/create_request.php" class="btn btn-agri btn-sm">নতুন চাহিদা</a></div>
<div class="card p-3"><div class="table-responsive"><table class="table mb-0 small">
    <thead><tr><th>#</th><th>ফসল</th><th>পরিমাণ</th><th>বাজেট</th><th>এলাকা</th><th>তারিখ</th><th>ম্যাচিং</th><th>অবস্থা</th><th></th></tr></thead>
    <tbody>
        <?php if (empty($reqs)): ?><tr><td colspan="9" class="text-center py-4 text-muted">কোনো চাহিদা নেই।</td></tr><?php else: ?>
            <?php foreach ($reqs as $r): ?><tr>
                <td>#<?php echo $r['id']; ?></td><td><strong><?php echo sanitize($r['crop_name']); ?></strong></td><td><?php echo number_format($r['required_quantity']); ?> কেজি</td>
                <td class="text-success fw-bold"><?php echo format_taka($r['max_price']); ?></td><td><?php echo sanitize($r['upazila']); ?></td><td class="text-muted"><?php echo date('d M Y', strtotime($r['delivery_date'])); ?></td>
                <td><a href="/buyer/matched_farmers.php?request_id=<?php echo $r['id']; ?>" class="badge bg-success text-decoration-none"><?php echo $r['m_cnt']; ?> জন কৃষক</a></td>
                <td><span class="badge bg-<?php echo $r['status']==='open'?'primary':'secondary'; ?>"><?php echo $r['status']; ?></span></td>
                <td><?php if ($r['status'] === 'open'): ?><a href="/buyer/my_requests.php?cancel=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline-danger py-0" onclick="return confirm('বাতিল করবেন?');"><i class="fas fa-times"></i></a><?php endif; ?></td>
            </tr><?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
