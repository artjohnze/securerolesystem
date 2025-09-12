<?php
// Destroy session and redirect to login.php
session_start();
require "db.php";
if (isset($_SESSION["user_id"])) {
    $conn->query("INSERT INTO logs (user_id, action) VALUES ({$_SESSION['user_id']}, 'Logged out')");
}
session_destroy();
header('Location: login.php');
exit();
