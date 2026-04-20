<?php
// Secure session parameters before starting
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS in production (InfinityFree supports HTTPS)
ini_set('session.cookie_samesite', 'Strict'); // Prevent cross-site request forgery attacks
session_start();

// Security Headers to prevent Clickjacking, MIME-sniffing, cross-site scripting
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");

// Disable error output in production, log it instead.
// For development locally we might want it on, but the prompt says:
// "All PHP files should have error reporting off in production but with custom user-friendly messages"
error_reporting(0);
ini_set('display_errors', 0);

// Database configuration
// Change these credentials for InfinityFree deployment
$host = 'sql106.infinityfree.com';
$port = '3306';
$dbname = 'if0_41283508_ecommerce_db';
$username = 'if0_41283508'; // default XAMPP username
$password = 'NPGCmpGMP'; // default XAMPP password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    // Set PDO options
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
}
catch (PDOException $e) {
    // Show a friendly message (not raw SQL error) as per requirement
    die("Database connection failed. Please check your configuration or make sure the database server is running.");
}

// Global helper function: Ensure user is logged in
function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = "Please login first.";
        header("Location: login.php");
        exit();
    }
}
?>
