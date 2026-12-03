<?php
// register.php - Ultra-compact Register Page
$pageTitle = 'নিবন্ধন';
require_once __DIR__ . '/includes/header.php';
if (is_logged_in()) { header("Location: /index.php"); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $n = sanitize($_POST['name'] ?? ''); $e = sanitize($_POST['email'] ?? ''); $ph = sanitize($_POST['phone'] ?? '');
    $p = $_POST['password'] ?? ''; $r = sanitize($_POST['role'] ?? ''); $d = sanitize($_POST['district'] ?? ''); $u = sanitize($_POST['upazila'] ?? '');
    if (!$n || !$e || !$ph || !$p || !$d || !$u) { $err = 'সকল তথ্য পূরণ করা আবশ্যক।'; }
    elseif (q("SELECT id FROM users WHERE email=?", [$e])->fetch()) { $err = 'এই ইমেইল ইতিমধ্যে ব্যবহৃত হয়েছে।'; }
    else {
        q("INSERT INTO users (name, email, phone, password, role, district, upazila, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())", [$n, $e, $ph, password_hash($p, PASSWORD_BCRYPT), $r, $d, $u]);
        $_SESSION['user_id'] = $pdo->lastInsertId(); $_SESSION['user_name'] = $n; $_SESSION['user_email'] = $e; $_SESSION['user_role'] = $r; $_SESSION['user_district'] = $d; $_SESSION['user_upazila'] = $u;
        header("Location: /" . $r . "/dashboard.php"); exit;
    }
}
?>
<div class="row justify-content-center"><div class="col-md-4"><div class="card p-3 my-3">
<h5 class="fw-bold text-center mb-2">নতুন অ্যাকাউন্ট</h5>
<?php if ($err): ?><div class="alert alert-danger py-1 small"><?php echo $err; ?></div><?php endif; ?>
<form method="POST"><input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
<div class="d-flex gap-3 small mb-2"><label><input type="radio" name="role" value="farmer" checked> কৃষক</label><label><input type="radio" name="role" value="buyer"> ক্রেতা</label></div>
<input type="text" name="name" class="form-control form-control-sm mb-2" required placeholder="নাম">
<div class="row g-1 mb-2"><div class="col-6"><input type="email" name="email" class="form-control form-control-sm" required placeholder="ইমেইল"></div><div class="col-6"><input type="tel" name="phone" class="form-control form-control-sm" required placeholder="ফোন"></div></div>
<div class="row g-1 mb-2"><div class="col-6"><input type="text" name="district" class="form-control form-control-sm" required value="Dhaka" placeholder="জেলা"></div><div class="col-6"><input type="text" name="upazila" class="form-control form-control-sm" required value="Savar" placeholder="উপজেলা"></div></div>
<input type="password" name="password" class="form-control form-control-sm mb-2" required placeholder="পাসওয়ার্ড">
<button type="submit" class="btn btn-agri btn-sm w-100">নিবন্ধন করুন</button></form>
<div class="text-center mt-2 small text-muted">একাউন্ট আছে? <a href="/login.php" class="text-success fw-bold">লগইন</a></div></div></div></div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
