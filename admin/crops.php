<?php

$pageTitle = 'ফসল ব্যবস্থাপনা';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crop_name'])) {
    q("INSERT INTO crops (crop_name, category, created_at) VALUES (?, ?, NOW())", [sanitize($_POST['crop_name']), sanitize($_POST['category'])]);
    header("Location: /admin/crops.php"); exit;
}
if (isset($_GET['del'])) {
    try { q("DELETE FROM crops WHERE id=?", [(int)$_GET['del']]); } catch (Exception $e) { set_flash('danger', 'ফসলের অধীন পণ্য থাকায় মুছে ফেলা যায়নি।'); }
    header("Location: /admin/crops.php"); exit;
}
$crops = q("SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.crop_id=c.id) AS p_cnt FROM crops c ORDER BY c.crop_name ASC")->fetchAll();
?>
<div class="row g-3">
    <div class="col-md-4"><div class="card p-3"><h6 class="fw-bold mb-3">নতুন ফসল যোগ</h6>
        <form method="POST"><input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <div class="mb-2"><label class="small fw-bold">নাম</label><input type="text" name="crop_name" class="form-control form-control-sm" required placeholder="উদা: রসুন"></div>
            <div class="mb-3"><label class="small fw-bold">ক্যাটাগরি</label><select name="category" class="form-select form-select-sm" required><option value="Grains">খাদ্যশস্য</option><option value="Vegetables">শাকসবজি</option><option value="Fruits">ফলমূল</option><option value="Spices">মসলা</option><option value="Cash Crops">অর্থকরী</option></select></div>
            <button type="submit" class="btn btn-agri btn-sm w-100">যুক্ত করুন</button>
        </form>
    </div></div>
    <div class="col-md-8"><div class="card p-3"><h6 class="fw-bold mb-2">বিদ্যমান ফসল</h6><div class="table-responsive"><table class="table mb-0 small">
        <thead><tr><th>#</th><th>নাম</th><th>ক্যাটাগরি</th><th>পণ্য সংখ্যা</th><th></th></tr></thead>
        <tbody><?php foreach ($crops as $c): ?><tr><td>#<?php echo $c['id']; ?></td><td><strong><?php echo sanitize($c['crop_name']); ?></strong></td><td><?php echo sanitize($c['category']); ?></td><td><?php echo $c['p_cnt']; ?> টি</td><td><a href="/admin/crops.php?del=<?php echo $c['id']; ?>" class="text-danger" onclick="return confirm('মুছবেন?');"><i class="fas fa-trash"></i></a></td></tr><?php endforeach; ?></tbody>
    </table></div></div></div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
