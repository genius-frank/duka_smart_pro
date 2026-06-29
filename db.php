<?php
$db_host = "localhost";
$db_user = "root";
$db_pass = ""; // NOSONAR — correct for local XAMPP. Change when deploying to hosting.
$db_name = "duka_smart";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die("<div style='font-family:Arial;padding:40px;color:red;'>
        <h2>⚠️ Database Connection Failed</h2>
        <p>" . mysqli_connect_error() . "</p>
        <p>Make sure XAMPP MySQL is running and you have imported schema.sql</p>
    </div>");
}
mysqli_set_charset($conn, "utf8mb4");

function get_settings() { // NOSONAR
    global $conn;
    $r = mysqli_query($conn, "SELECT * FROM settings LIMIT 1");
    return mysqli_fetch_assoc($r) ?: ['shop_name'=>'DukaSmart','currency'=>'KES'];
}

function fmt($amount) {
    $s = get_settings();
    return $s['currency'] . ' ' . number_format((float)$amount, 2);
}

function clean($val) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($val))));
}

function low_stock_count() { // NOSONAR
    global $conn;
    $r = mysqli_query($conn, "SELECT COUNT(*) c FROM products WHERE quantity <= low_stock_alert AND is_active=1");
    return (int)mysqli_fetch_assoc($r)['c'];
}

function customer_balance($customer_id) { // NOSONAR
    global $conn;
    $cid  = (int)$customer_id;
    $owed = (float)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) t FROM sales WHERE customer_id=$cid AND payment_method='credit'"))['t'];
    $paid = (float)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) t FROM credit_payments WHERE customer_id=$cid"))['t'];
    return $owed - $paid;
}

function credit_customers_count() { // NOSONAR
    global $conn;
    $r = mysqli_query($conn, "SELECT c.id,
        (COALESCE((SELECT SUM(total) FROM sales WHERE customer_id=c.id AND payment_method='credit'),0)
         - COALESCE((SELECT SUM(amount) FROM credit_payments WHERE customer_id=c.id),0)) bal
        FROM customers c HAVING bal > 0");
    return (int)mysqli_num_rows($r);
}

function total_credit_outstanding() { // NOSONAR
    global $conn;
    $owed = (float)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) t FROM sales WHERE payment_method='credit'"))['t'];
    $paid = (float)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) t FROM credit_payments"))['t'];
    return $owed - $paid;
}
