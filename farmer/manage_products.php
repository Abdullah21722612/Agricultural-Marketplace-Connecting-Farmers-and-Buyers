<?php
// farmer/manage_products.php - Compact Manage Products
$pageTitle = 'আমার ফসল';
require_once __DIR__ . '/../includes/header.php';
require_role('farmer');
$fid = $user['id'];
if (isset($_GET['action'], $_GET['id'])) {
    $pid = (int)$_GET['id'];
    if ($_GET['action'] === 'toggle') { $p = q("SELECT status FROM products WHERE id=? AND farmer_id=?", [$pid, $fid])->fetch(); if ($p) q("UPDATE products SET status=? WHERE id=?", [$p['status']==='available'?'hidden':'available', $pid]); }
    elseif ($_GET['action'] === 'delete') { q("DELETE FROM products WHERE id=? AND farmer_id=?", [$pid, $fid]); }
    header("Location: /farmer/manage_products.php"); exit;
}
$prods = q("SELECT p.*, c.crop_name FROM products p JOIN crops c ON p.crop_id=c.id WHERE p.farmer_id=? ORDER BY p.id DESC", [$fid])->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h5 class="fw-bold mb-0">আমার ফসলের তালিকা</h5><a href="/farmer/add_product.php" class="btn btn-agri btn-sm">নতুন ফসল</a></div>
<div class="card p-3"><div class="table-responsive"><table class="table mb-0 small">
    <thead><tr><th>নাম</th><th>ফসল</th><th>মজুদ</th><th>দর</th><th>এলাকা</th><th>অবস্থা</th><th>অ্যাকশন</th></tr></thead>
    <tbody>
        <?php if (empty($prods)): ?><tr><td colspan="7" class="text-center py-3 text-muted">কোনো পণ্য তালিকাভুক্ত নেই।</td></tr><?php else: foreach ($prods as $p): ?>
            <tr><td><strong><?php echo sanitize($p['product_name']); ?></strong></td><td><?php echo sanitize($p['crop_name']); ?></td><td><strong><?php echo number_format($p['quantity']); ?> কেজি</strong></td><td class="text-success fw-bold"><?php echo format_taka($p['price_per_kg']); ?></td><td class="small"><?php echo sanitize($p['upazila']); ?></td><td><span class="badge bg-<?php echo $p['status']==='available'?'success':'secondary'; ?>"><?php echo $p['status']; ?></span></td>
                <td><a href="/product_details.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-secondary py-0"><i class="fas fa-eye"></i></a> <a href="/farmer/manage_products.php?action=toggle&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-warning py-0"><i class="fas fa-toggle-on"></i></a> <a href="/farmer/manage_products.php?action=delete&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger py-0" onclick="return confirm('মুছে ফেলতে চান?');"><i class="fas fa-trash"></i></a></td>
            </tr>
        <?php endforeach; endif; ?>
    </tbody>
</table></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
