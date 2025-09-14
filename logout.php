<?php
// Destroy session and redirect to login.php
session_start();
require "db.php";

header('Location: login.php');
exit();
