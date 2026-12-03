<?php
// login.php - Ultra-compact Login with 1-Click Demo
$pageTitle = 'লগইন';
require_once __DIR__ . '/includes/header.php';
if (is_logged_in()) { header("Location: /" . $_SESSION['user_role'] . "/dashboard.php"); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = q("SELECT * FROM users WHERE email=? LIMIT 1", [trim(sanitize($_POST['email'] ?? ''))])->fetch();
    if ($u && password_verify(trim($_POST['password'] ?? ''), $u['password'])) {
        $_SESSION['user_id'] = $u['id']; $_SESSION['user_name'] = $u['name']; $_SESSION['user_email'] = $u['email'];
        $_SESSION['user_role'] = $u['role']; $_SESSION['user_district'] = $u['district']; $_SESSION['user_upazila'] = $u['upazila'];
        header("Location: /" . $u['role'] . "/dashboard.php"); exit;
    } else { $err = 'ইমেইল অথবা পাসওয়ার্ড সঠিক নয়।'; }
}
?>
<div class="row justify-content-center"><div class="col-md-4"><div class="card p-3 my-3">
<h5 class="fw-bold text-center mb-2">লগইন</h5>
<?php if ($err): ?><div class="alert alert-danger py-1 small"><?php echo $err; ?></div><?php endif; ?>
<form method="POST"><input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
<div class="mb-2"><input type="email" id="em" name="email" class="form-control form-control-sm" required placeholder="ইমেইল"></div>
<div class="mb-2"><input type="password" id="pw" name="password" class="form-control form-control-sm" required placeholder="পাসওয়ার্ড"></div>
<button type="submit" class="btn btn-agri btn-sm w-100">প্রবেশ করুন</button></form>
<div class="text-center mt-2 small text-muted">অ্যাকাউন্ট নেই? <a href="/register.php" class="text-success fw-bold">নিবন্ধন</a></div></div>
<div class="card p-2 bg-light border-0 small text-center"><span class="small mb-1 d-block">১-ক্লিক ডেমো লগইন:</span>
<div class="d-flex justify-content-center gap-1">
<button type="button" class="btn btn-outline-success btn-sm py-0" onclick="setL('rafiqul@gmail.com')">কৃষক</button>
<button type="button" class="btn btn-outline-primary btn-sm py-0" onclick="setL('hassan@gmail.com')">ক্রেতা</button>
<button type="button" class="btn btn-outline-danger btn-sm py-0" onclick="setL('admin@agrimarket.com')">অ্যাডমিন</button>
</div></div></div></div>
<script>function setL(e){document.getElementById('em').value=e;document.getElementById('pw').value='password123';}</script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
