<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) session_start();
function is_logged_in() { return isset($_SESSION['user_id']); }
function current_user() { return is_logged_in() ? ['id'=>$_SESSION['user_id'],'name'=>$_SESSION['user_name']??'','email'=>$_SESSION['user_email']??'','role'=>$_SESSION['user_role']??'','district'=>$_SESSION['user_district']??'','upazila'=>$_SESSION['user_upazila']??''] : null; }
function require_login($u = '/login.php') { if (!is_logged_in()) { $_SESSION['flash_warning'] = 'প্রথমে লগইন করুন।'; header("Location: $u"); exit; } }
function require_role($r) { require_login(); if ($_SESSION['user_role'] !== $r) { header("Location: /" . $_SESSION['user_role'] . "/dashboard.php"); exit; } }
