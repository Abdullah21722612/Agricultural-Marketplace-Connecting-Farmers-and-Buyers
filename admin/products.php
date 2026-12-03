<?php
// admin/products.php - Compact Admin Products
$pageTitle = 'সকল পণ্য';
require_once __DIR__ . '/../includes/header.php';
require_role('admin');
if (isset($_GET['action'], $_GET['id'])) {
    $pid = (int)$_GET['id'];
    if ($_GET['action'] === 'toggle') { $p = q("SELECT status FROM products WHERE id=?", [$pid])->fetch(); if ($p) q("UPDATE products SET status=? WHERE id=?", [$p['status']==='available'?'hidden':'available', $pid]); }
    elseif ($_GET['action'] === 'del') { q("DELETE FROM products WHERE id=?", [$pid]); }
    header("Location: /admin/products.php"); exit;
}
$prods = q("SELECT p.*, c.crop_name, u.name AS f_name FROM products p JOIN crops c ON p.crop_id=c.id JOIN users u ON p.farmer_id=u.id ORDER BY p.id DESC")->fetchAll();
?>
<h5 class="fw-bold mb-3">সকল প্রকাশিত কৃষিপণ্য</h5>
<div class="card p-3"><div class="table-responsive"><table class="table mb-0 small">
    <thead><tr><th>#</th><th>নাম</th><th>ফসল</th><th>কৃষক</th><th>মজুদ</th><th>দর</th><th>এলাকা</th><th>স্ট্যাটাস</th><th></th></tr></thead>
    <tbody><?php foreach ($prods as $p): ?>
        <tr><td>#<?php echo $p['id']; ?></td><td><strong><?php echo sanitize($p['product_name']); ?></strong></td><td><?php echo sanitize($p['crop_name']); ?></td><td><?php echo sanitize($p['f_name']); ?></td><td><?php echo number_format($p['quantity']); ?> কেজি</td><td class="text-success fw-bold"><?php echo format_taka($p['price_per_kg']); ?></td><td><?php echo sanitize($p['upazila']); ?></td><td><span class="badge bg-<?php echo $p['status']==='available'?'success':'secondary'; ?>"><?php echo $p['status']; ?></span></td>
            <td><a href="/admin/products.php?action=toggle&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-warning py-0">টগল</a> <a href="/admin/products.php?action=del&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger py-0" onclick="return confirm('মুছবেন?');"><i class="fas fa-trash"></i></a></td>
        </tr><?php endforeach; ?>
    </tbody>
</table></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
