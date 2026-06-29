<?php
require_once 'auth.php';
require_once 'db.php';
if (($_SESSION['role'] ?? '') !== 'admin') { header("Location: dashboard.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = clean($_POST['full_name'] ?? '');
    $username  = clean($_POST['username'] ?? '');
    $password  = $_POST['password'] ?? '';

    if ($full_name && $username && strlen($password) >= 6) {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE username='" . mysqli_real_escape_string($conn, $username) . "'");
        if (mysqli_num_rows($check) > 0) {
            header("Location: settings.php?msg=" . urlencode("Username already taken") . "&type=danger"); exit();
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password, full_name, role) VALUES (?,?,?,'cashier')");
        mysqli_stmt_bind_param($stmt, "sss", $username, $hash, $full_name);
        mysqli_stmt_execute($stmt);
        header("Location: settings.php?msg=" . urlencode("Cashier \"$full_name\" added!") . "&type=success"); exit();
    }
}
header("Location: settings.php?msg=" . urlencode("Please fill all fields correctly") . "&type=danger"); exit();
