<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); exit();
}
// Check subscription after auth
require_once __DIR__ . '/subscription.php';
check_subscription();
