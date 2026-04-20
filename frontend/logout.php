<?php
require_once '../backend/config/database.php';
session_unset();
session_destroy();
session_start();
$_SESSION['success'] = "You have been logged out successfully.";
header("Location: login.php");
exit();
?>
