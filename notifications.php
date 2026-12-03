<?php
// notifications.php - Ultra-compact Notifications
$pageTitle = 'বিজ্ঞপ্তি';
require_once __DIR__ . '/includes/header.php';
require_login();
$uid = $user['id'];
if (isset($_GET['read_all'])) { q("UPDATE notifications SET is_read=1 WHERE user_id=?", [$uid]); header("Location: /notifications.php"); exit; }
if (isset($_GET['r'])) { q("UPDATE notifications SET is_read=1 WHERE id=? AND user_id=?", [(int)$_GET['r'], $uid]); header("Location: /notifications.php"); exit; }
$notifs = q("SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC", [$uid])->fetchAll();
?>
<div class="row justify-content-center"><div class="col-md-7"><div class="card p-3">
<div class="d-flex justify-content-between align-items-center mb-2"><h6 class="fw-bold mb-0">বিজ্ঞপ্তিসমূহ</h6><?php if ($notifs): ?><a href="/notifications.php?read_all=1" class="btn btn-outline-secondary btn-sm py-0">সব পঠিত করুন</a><?php endif; ?></div>
<?php if (empty($notifs)): ?><div class="text-center py-3 text-muted small">কোনো বিজ্ঞপ্তি নেই।</div><?php else: ?><div class="list-group list-group-flush">
<?php foreach ($notifs as $n): ?>
<div class="list-group-item d-flex justify-content-between px-0 py-2 small <?php echo !$n['is_read']?'fw-bold bg-light px-2 rounded':''; ?>">
<div><span class="badge bg-secondary-subtle text-dark me-1"><?php echo sanitize($n['notification_type']); ?></span><?php echo sanitize($n['message']); ?><div class="text-muted" style="font-size:0.7rem;"><?php echo date('d M, h:i A', strtotime($n['created_at'])); ?></div></div>
<?php if (!$n['is_read']): ?><a href="/notifications.php?r=<?php echo $n['id']; ?>" class="btn btn-sm btn-light py-0"><i class="fas fa-check"></i></a><?php endif; ?></div>
<?php endforeach; ?></div><?php endif; ?></div></div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
