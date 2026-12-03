<?php
// includes/header.php - Ultra-compact Minimal Header
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
$user = current_user();
$unread = $user ? get_unread_notifications_count($pdo, $user['id']) : 0;
?>
<!DOCTYPE html><html lang="bn"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title><?php echo isset($pageTitle) ? sanitize($pageTitle) . ' | কৃষি বাজার' : 'কৃষি বাজার'; ?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet"><link href="/assets/css/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg navbar-agri sticky-top"><div class="container"><a class="navbar-brand fw-bold text-success" href="/index.php"><i class="fas fa-seedling me-1"></i>কৃষি বাজার</a>
<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#n"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="n"><ul class="navbar-nav me-auto"><li class="nav-item"><a class="nav-link" href="/index.php">হোম</a></li><li class="nav-item"><a class="nav-link" href="/products.php">পণ্যসমূহ</a></li><li class="nav-item"><a class="nav-link" href="/groups.php">দলগত বিক্রয়</a></li>
<?php if ($user): ?><li class="nav-item"><a class="nav-link" href="/<?php echo $user['role']; ?>/dashboard.php">ড্যাশবোর্ড</a></li><?php if ($user['role']==='farmer'): ?><li class="nav-item"><a class="nav-link" href="/farmer/matches.php">ম্যাচিং</a></li><li class="nav-item"><a class="nav-link" href="/farmer/orders.php">অর্ডার</a></li><?php elseif ($user['role']==='buyer'): ?><li class="nav-item"><a class="nav-link" href="/buyer/create_request.php">চাহিদা</a></li><li class="nav-item"><a class="nav-link" href="/buyer/orders.php">অর্ডার</a></li><?php endif; ?><?php endif; ?></ul>
<ul class="navbar-nav ms-auto align-items-center"><?php if ($user): ?><li class="nav-item me-2"><a class="nav-link position-relative" href="/notifications.php"><i class="far fa-bell"></i><?php if ($unread): ?><span class="position-absolute top-1 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem;"><?php echo $unread; ?></span><?php endif; ?></a></li><li class="nav-item"><a class="nav-link text-muted small" href="/<?php echo $user['role']; ?>/profile.php"><?php echo sanitize($user['name']); ?></a></li><li class="nav-item ms-2"><a class="btn btn-outline-danger btn-sm py-0" href="/logout.php">লগআউট</a></li><?php else: ?><li class="nav-item"><a class="nav-link" href="/login.php">লগইন</a></li><li class="nav-item ms-2"><a class="btn btn-agri btn-sm" href="/register.php">নিবন্ধন</a></li><?php endif; ?></ul></div></div></nav>
<main class="py-3"><div class="container"><?php display_flash(); ?>
