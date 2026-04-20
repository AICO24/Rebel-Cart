<?php
require_once '../backend/config/database.php';

if (isset($_SESSION['user_id'])) {
    header("Location: products.php");
    exit();
}
else {
    header("Location: login.php");
    exit();
}
?>
