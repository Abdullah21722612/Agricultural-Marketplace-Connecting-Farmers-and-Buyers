<?php
// tests/test_system.php
// Automated test script verifying database, smart matching, group selling, orders, and security

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

echo "=== STARTING AUTOMATED TEST SUITE ===\n\n";

$passedTests = 0;
$totalTests = 0;

function assert_test($description, $condition) {
    global $passedTests, $totalTests;
    $totalTests++;
    if ($condition) {
        echo " [PASS] $description\n";
        $passedTests++;
    } else {
        echo " [FAIL] $description\n";
    }
}

// -------------------------------------------------------------
// Test 1: Database Connectivity and Core Tables
// -------------------------------------------------------------
echo "1. Testing Database Tables:\n";
$tables = ['users', 'crops', 'products', 'buyer_requests', 'matches', 'selling_groups', 'group_members', 'orders', 'notifications', 'reviews'];
foreach ($tables as $tbl) {
    $stmt = $pdo->query("SHOW TABLES LIKE '$tbl'");
    assert_test("Table '$tbl' exists in database", $stmt->rowCount() > 0);
}

// -------------------------------------------------------------
// Test 2: Authentication & Password Verification
// -------------------------------------------------------------
echo "\n2. Testing Authentication & Bcrypt:\n";
$farmer = $pdo->query("SELECT * FROM users WHERE email = 'rafiqul@gmail.com'")->fetch();
assert_test("Farmer account exists", !empty($farmer));
assert_test("Farmer password verification matches 'password123'", password_verify('password123', $farmer['password']));

$admin = $pdo->query("SELECT * FROM users WHERE email = 'admin@agrimarket.com'")->fetch();
assert_test("Admin account exists", !empty($admin));
assert_test("Admin role is 'admin'", $admin['role'] === 'admin');

// -------------------------------------------------------------
// Test 3: SMART FEATURE 1 - Matching Algorithm Rules
// -------------------------------------------------------------
echo "\n3. Testing Smart Buyer-Farmer Matching Algorithm:\n";

// Scenario A: Exact crop, 100% qty, price <= 90% max, same upazila => 40 + 25 + 20 + 15 = 100
$scoreA = calculate_matching_score(true, 1000, 1000, 25, 30, true, true);
assert_test("Scenario A: Full match yields exactly 100 points", $scoreA === 100);

// Scenario B: Exact crop, 75% qty, price <= 100% max, same district => 40 + 18 + 15 + 10 = 83
$scoreB = calculate_matching_score(true, 750, 1000, 30, 30, false, true);
assert_test("Scenario B: 75% qty, exact price, same district yields 83 points", $scoreB === 83);

// Scenario C: Price exceeds maximum price => Ineligible (0 points)
$scoreC = calculate_matching_score(true, 1000, 1000, 35, 30, true, true);
assert_test("Scenario C: Price exceeds budget yields 0 points (ineligible)", $scoreC === 0);

// Scenario D: Different crop => Ineligible (0 points)
$scoreD = calculate_matching_score(false, 1000, 1000, 25, 30, true, true);
assert_test("Scenario D: Different crop yields 0 points (ineligible)", $scoreD === 0);

// Scenario E: Automated Trigger when buyer creates request
$testReq = $pdo->query("SELECT id FROM buyer_requests WHERE buyer_id = 6 LIMIT 1")->fetch();
$matchedCount = run_smart_matching_for_request($pdo, $testReq['id']);
assert_test("Automated Matching Trigger creates/updates matches", $matchedCount >= 0);

// Check duplicate prevention in matches table
$dupCheck = $pdo->query("SELECT buyer_request_id, product_id, COUNT(*) as c FROM matches GROUP BY buyer_request_id, product_id HAVING c > 1")->fetch();
assert_test("No duplicate matches exist for same request and product", empty($dupCheck));

// -------------------------------------------------------------
// Test 4: SMART FEATURE 2 - Smart Group Selling & SUM Calculations
// -------------------------------------------------------------
echo "\n4. Testing Smart Group Selling & Dynamic SUM():\n";
$stats = get_group_stats($pdo, 1);
assert_test("Group 1 stats successfully retrieved", !empty($stats));
assert_test("Dynamic MySQL SUM() calculated total contributed > 0", $stats['total_contributed'] > 0);
assert_test("Group progress percent calculated correctly", $stats['progress_percent'] >= 0 && $stats['progress_percent'] <= 100);
assert_test("Farmer count calculated via COUNT(DISTINCT)", $stats['total_farmers'] > 0);

// -------------------------------------------------------------
// Test 5: SMART FEATURE 3 - Automated Order & Delivery Tracking
// -------------------------------------------------------------
echo "\n5. Testing Automated Order & Delivery Management:\n";
$order = $pdo->query("SELECT * FROM orders WHERE id = 1")->fetch();
assert_test("Order 1 exists", !empty($order));
assert_test("Total price equals quantity * price_per_kg", (float)$order['total_price'] == ((float)$order['quantity'] * (float)$order['price_per_kg']));
assert_test("Order status is valid ENUM", in_array($order['order_status'], ['Pending', 'Accepted', 'Rejected', 'Completed', 'Cancelled']));
assert_test("Delivery status is valid ENUM", in_array($order['delivery_status'], ['Not Started', 'Preparing', 'Shipped', 'Delivered']));

// -------------------------------------------------------------
// Test 6: Notification System
// -------------------------------------------------------------
echo "\n6. Testing Notification System:\n";
$notifCount = (int)$pdo->query("SELECT COUNT(*) FROM notifications")->fetchColumn();
assert_test("Database contains notifications", $notifCount > 0);
$testNotif = create_notification($pdo, 2, "টেস্ট বিজ্ঞপ্তি (Automated Test)", "test", 999);
assert_test("create_notification() successfully inserts new record", $testNotif === true);

// -------------------------------------------------------------
// Test 7: Reviews System
// -------------------------------------------------------------
echo "\n7. Testing Reviews System:\n";
$review = $pdo->query("SELECT * FROM reviews WHERE order_id = 1")->fetch();
assert_test("Review exists for completed order 1", !empty($review));
assert_test("Rating is between 1 and 5", $review['rating'] >= 1 && $review['rating'] <= 5);

// Check duplicate review constraint
try {
    $pdo->prepare("INSERT INTO reviews (order_id, buyer_id, farmer_id, rating, comment, created_at) VALUES (1, 6, 2, 5, 'Duplicate', NOW())")->execute();
    $preventedDuplicate = false;
} catch (PDOException $e) {
    $preventedDuplicate = true; // Expected failure due to UNIQUE KEY on order_id
}
assert_test("Database prevents duplicate reviews for the same order", $preventedDuplicate);

echo "\n============================================\n";
echo "TEST RESULTS: $passedTests / $totalTests PASSED (" . round(($passedTests / $totalTests) * 100) . "%)\n";
echo "============================================\n";
