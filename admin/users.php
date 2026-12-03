<?php
// admin/users.php - Compact Admin Users
$pageTitle = 'ব্যবহারকারী তালিকা';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
if (isset($_GET['del'])) {
    $delId = (int)$_GET['del'];
    if ($delId !== (int)$user['id']) q("DELETE FROM users WHERE id=?", [$delId]);
    header("Location: /admin/users.php"); exit;
}
$users = q("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>
<h5 class="fw-bold mb-3">নিবন্ধিত ব্যবহারকারী তালিকা</h5>
<div class="card p-3"><div class="table-responsive"><table class="table mb-0 small">
    <thead><tr><th>#</th><th>নাম</th><th>ইমেইল</th><th>মোবাইল</th><th>ভূমিকা</th><th>এলাকা</th><th></th></tr></thead>
    <tbody><?php foreach ($users as $u): ?>
        <tr><td>#<?php echo $u['id']; ?></td><td><strong><?php echo sanitize($u['name']); ?></strong></td><td><?php echo sanitize($u['email']); ?></td><td><?php echo sanitize($u['phone']); ?></td><td><span class="badge bg-<?php echo $u['role']==='farmer'?'success':($u['role']==='buyer'?'primary':'danger'); ?>"><?php echo $u['role']; ?></span></td><td><?php echo sanitize($u['upazila']); ?>, <?php echo sanitize($u['district']); ?></td>
            <td><?php if ($u['id'] != $user['id']): ?><a href="/admin/users.php?del=<?php echo $u['id']; ?>" class="text-danger" onclick="return confirm('মুছবেন?');"><i class="fas fa-trash"></i></a><?php endif; ?></td>
        </tr><?php endforeach; ?>
    </tbody>
</table></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
