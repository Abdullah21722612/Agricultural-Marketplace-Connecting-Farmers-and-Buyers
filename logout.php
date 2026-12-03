<?php
// logout.php
if (session_status() === PHP_SESSION_NONE) session_start();
$_SESSION = [];
session_destroy();
session_start();
$_SESSION['flash_info'] = 'সফলভাবে লগআউট হয়েছেন।';
header("Location: /login.php"); exit;
