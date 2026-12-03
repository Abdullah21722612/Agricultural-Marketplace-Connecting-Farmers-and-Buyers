<?php
// farmer/profile.php - Compact Farmer Profile
$pageTitle = 'প্রোফাইল';
require_once __DIR__ . '/../includes/header.php';
require_role('farmer');
$fid = $user['id']; $u = q("SELECT * FROM users WHERE id=?", [$fid])->fetch();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = sanitize($_POST['name'] ?? ''); $p = sanitize($_POST['phone'] ?? ''); $d = sanitize($_POST['district'] ?? ''); $upz = sanitize($_POST['upazila'] ?? ''); $pwd = $_POST['new_password'] ?? '';
    if ($n && $p && $d && $upz) {
        if ($pwd && strlen($pwd) >= 6) { q("UPDATE users SET name=?, phone=?, district=?, upazila=?, password=? WHERE id=?", [$n, $p, $d, $upz, password_hash($pwd, PASSWORD_BCRYPT), $fid]); }
        else { q("UPDATE users SET name=?, phone=?, district=?, upazila=? WHERE id=?", [$n, $p, $d, $upz, $fid]); }
        $_SESSION['user_name'] = $n; $_SESSION['user_district'] = $d; $_SESSION['user_upazila'] = $upz;
        set_flash('success', 'প্রোফাইল আপডেট হয়েছে।'); header("Location: /farmer/profile.php"); exit;
    }
}
?>
<div class="row justify-content-center"><div class="col-md-5"><div class="card p-4">
    <h5 class="fw-bold mb-3">কৃষক প্রোফাইল সম্পাদন</h5>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
        <div class="mb-2"><label class="small fw-bold">ইমেইল</label><input type="text" class="form-control form-control-sm bg-light" value="<?php echo sanitize($u['email']); ?>" readonly></div>
        <div class="mb-2"><label class="small fw-bold">নাম</label><input type="text" name="name" class="form-control form-control-sm" required value="<?php echo sanitize($u['name']); ?>"></div>
        <div class="mb-2"><label class="small fw-bold">ফোন</label><input type="tel" name="phone" class="form-control form-control-sm" required value="<?php echo sanitize($u['phone']); ?>"></div>
        <div class="row g-2 mb-2"><div class="col-6"><label class="small fw-bold">জেলা</label><input type="text" name="district" class="form-control form-control-sm" required value="<?php echo sanitize($u['district']); ?>"></div><div class="col-6"><label class="small fw-bold">উপজেলা</label><input type="text" name="upazila" class="form-control form-control-sm" required value="<?php echo sanitize($u['upazila']); ?>"></div></div>
        <div class="mb-3"><label class="small fw-bold">নতুন পাসওয়ার্ড</label><input type="password" name="new_password" class="form-control form-control-sm" placeholder="পরিবর্তন না করলে ফাঁকা রাখুন"></div>
        <button type="submit" class="btn btn-agri btn-sm w-100">সংরক্ষণ করুন</button>
    </form>
</div></div></div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
