<?php
// includes/functions.php - Compact Core Algorithms & Helpers
if (session_status() === PHP_SESSION_NONE) session_start();
function q($sql, $p = []) { global $pdo; $s = $pdo->prepare($sql); $s->execute($p); return $s; }
function sanitize($d) { return htmlspecialchars(trim((string)$d), ENT_QUOTES, 'UTF-8'); }
function set_flash($t, $m) { $_SESSION['flash_'.$t] = $m; }
function display_flash() {
    foreach (['success','danger','warning','info'] as $t) {
        if (!empty($_SESSION['flash_'.$t])) { echo '<div class="alert alert-'.$t.' py-2 small mb-2">'.sanitize($_SESSION['flash_'.$t]).'</div>'; unset($_SESSION['flash_'.$t]); }
    }
}
function csrf_token() { return $_SESSION['csrf_token'] ?? ($_SESSION['csrf_token'] = bin2hex(random_bytes(16))); }
function verify_csrf($t) { return !empty($t) && hash_equals($_SESSION['csrf_token'] ?? '', $t); }
function format_taka($n) { return '৳' . number_format((float)$n, 2); }
function get_unread_notifications_count($pdo, $uId) { return $uId ? (int)q("SELECT COUNT(*) FROM notifications WHERE user_id=? AND is_read=0", [$uId])->fetchColumn() : 0; }
function create_notification($pdo, $uId, $msg, $type, $relId = null) { return q("INSERT INTO notifications (user_id, message, notification_type, related_id, is_read, created_at) VALUES (?, ?, ?, ?, 0, NOW())", [$uId, $msg, $type, $relId])->rowCount() > 0; }

// SMART FEATURE 1: 100-Point Rule-Based Matching Algorithm
function calculate_matching_score($cropMatch, $avail, $req, $price, $maxPrice, $sameUp, $sameDist) {
    if (!$cropMatch || $price > $maxPrice) return 0;
    $q = ($avail >= $req) ? 25 : (($avail >= $req * 0.75) ? 18 : (($avail >= $req * 0.5) ? 10 : ($avail > 0 ? 5 : 0)));
    return 40 + $q + (($price <= $maxPrice * 0.90) ? 20 : 15) + ($sameUp ? 15 : ($sameDist ? 10 : 5));
}
function get_match_badge($s) {
    $c = ($s >= 80) ? 'success' : (($s >= 60) ? 'primary' : 'warning text-dark');
    return "<span class='badge bg-$c'>" . (($s >= 80) ? 'চমৎকার' : (($s >= 60) ? 'ভালো' : 'আংশিক')) . " ($s%)</span>";
}
function run_smart_matching_for_request($pdo, $rId) {
    $r = q("SELECT r.*, c.crop_name, u.name AS b_name FROM buyer_requests r JOIN crops c ON r.crop_id=c.id JOIN users u ON r.buyer_id=u.id WHERE r.id=?", [$rId])->fetch();
    if (!$r) return 0;
    $prods = q("SELECT p.*, u.name AS f_name FROM products p JOIN users u ON p.farmer_id=u.id WHERE p.crop_id=? AND p.status='available' AND p.quantity>0", [$r['crop_id']])->fetchAll();
    $cnt = 0;
    foreach ($prods as $p) {
        $s = calculate_matching_score(true, (float)$p['quantity'], (float)$r['required_quantity'], (float)$p['price_per_kg'], (float)$r['max_price'], !strcasecmp($p['upazila'], $r['upazila']), !strcasecmp($p['district'], $r['district']));
        if ($s > 0) {
            $ex = q("SELECT id FROM matches WHERE buyer_request_id=? AND product_id=?", [$rId, $p['id']])->fetch();
            if (!$ex) {
                q("INSERT INTO matches (buyer_request_id, product_id, matching_score, created_at) VALUES (?, ?, ?, NOW())", [$rId, $p['id'], $s]);
                create_notification($pdo, $p['farmer_id'], "আপনার '{$p['product_name']}' এর জন্য ক্রেতা ({$r['b_name']}) পাওয়া গেছে! ($s%)", 'match', $rId);
                create_notification($pdo, $r['buyer_id'], "আপনার {$r['crop_name']} এর জন্য কৃষক ({$p['f_name']}) পাওয়া গেছে! ($s%)", 'match', $p['id']);
                $cnt++;
            } else { q("UPDATE matches SET matching_score=? WHERE id=?", [$s, $ex['id']]); }
        }
    }
    return $cnt;
}
function run_smart_matching_for_product($pdo, $pId) {
    $p = q("SELECT p.*, c.crop_name, u.name AS f_name FROM products p JOIN crops c ON p.crop_id=c.id JOIN users u ON p.farmer_id=u.id WHERE p.id=?", [$pId])->fetch();
    if (!$p || $p['status'] !== 'available') return 0;
    $reqs = q("SELECT r.*, u.name AS b_name FROM buyer_requests r JOIN users u ON r.buyer_id=u.id WHERE r.crop_id=? AND r.status='open'", [$p['crop_id']])->fetchAll();
    $cnt = 0;
    foreach ($reqs as $r) {
        $s = calculate_matching_score(true, (float)$p['quantity'], (float)$r['required_quantity'], (float)$p['price_per_kg'], (float)$r['max_price'], !strcasecmp($p['upazila'], $r['upazila']), !strcasecmp($p['district'], $r['district']));
        if ($s > 0) {
            $ex = q("SELECT id FROM matches WHERE buyer_request_id=? AND product_id=?", [$r['id'], $pId])->fetch();
            if (!$ex) {
                q("INSERT INTO matches (buyer_request_id, product_id, matching_score, created_at) VALUES (?, ?, ?, NOW())", [$r['id'], $pId, $s]);
                create_notification($pdo, $p['farmer_id'], "নতুন ফসলে ক্রেতার চাহিদা ({$r['b_name']}) ম্যাচ করেছে! ($s%)", 'match', $r['id']);
                create_notification($pdo, $r['buyer_id'], "আপনার চাহিদায় নতুন কৃষক ({$p['f_name']}) ম্যাচ করেছে! ($s%)", 'match', $pId);
                $cnt++;
            } else { q("UPDATE matches SET matching_score=? WHERE id=?", [$s, $ex['id']]); }
        }
    }
    return $cnt;
}

// SMART FEATURE 2: Group Selling Dynamic SUM()
function get_group_stats($pdo, $gId) {
    $g = q("SELECT g.*, c.crop_name, u.name AS owner_name, u.phone AS owner_phone FROM selling_groups g JOIN crops c ON g.crop_id=c.id JOIN users u ON g.owner_id=u.id WHERE g.id=?", [$gId])->fetch();
    if (!$g) return null;
    $sum = q("SELECT COALESCE(SUM(contribution_quantity), 0) AS total_contributed, COUNT(DISTINCT farmer_id) AS total_farmers FROM group_members WHERE group_id=?", [$gId])->fetch();
    $tot = (float)$sum['total_contributed']; $tgt = (float)$g['target_quantity']; $pct = $tgt > 0 ? min(100, round(($tot / $tgt) * 100, 1)) : 0;
    if ($tot >= $tgt && $g['status'] === 'open') { q("UPDATE selling_groups SET status='target_reached' WHERE id=?", [$gId]); $g['status'] = 'target_reached'; }
    return ['group' => $g, 'total_contributed' => $tot, 'total_farmers' => (int)$sum['total_farmers'], 'remaining_quantity' => max(0, $tgt - $tot), 'progress_percent' => $pct, 'is_target_reached' => ($tot >= $tgt)];
}

// Status Badges
function get_order_status_badge($s) {
    $m = ['Pending'=>'warning text-dark','Accepted'=>'primary','Rejected'=>'danger','Completed'=>'success','Cancelled'=>'secondary'];
    $b = ['Pending'=>'অপেক্ষমান','Accepted'=>'গৃহীত','Rejected'=>'বাতিল','Completed'=>'সম্পন্ন','Cancelled'=>'স্থগিত'];
    return "<span class='badge bg-" . ($m[$s] ?? 'secondary') . "'>" . ($b[$s] ?? $s) . "</span>";
}
function get_delivery_status_badge($s) {
    $m = ['Not Started'=>'secondary','Preparing'=>'info text-dark','Shipped'=>'primary','Delivered'=>'success'];
    $b = ['Not Started'=>'শুরু হয়নি','Preparing'=>'প্রস্তুত হচ্ছে','Shipped'=>'শিপমেন্টে','Delivered'=>'ডেলিভারি সম্পন্ন'];
    return "<span class='badge bg-" . ($m[$s] ?? 'secondary') . "'>" . ($b[$s] ?? $s) . "</span>";
}
function get_payment_status_badge($s) { return "<span class='badge bg-" . ($s === 'Paid' ? 'success' : 'danger') . "'>" . ($s === 'Paid' ? 'পরিশোধিত' : 'অপরিশোধিত') . "</span>"; }
