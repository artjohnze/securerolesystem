<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
require "db.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Rule-Based System</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="dashboard.php" class="nav-link">Dashboard</a></li>
                    <li class="nav-item"><a href="inventory/index.php" class="nav-link">Inventory</a></li>
                    <li class="nav-item"><a href="stock/index.php" class="nav-link">Stock</a></li>
                    <li class="nav-item"><a href="users/list.php" class="nav-link">Users</a></li>
                    <li class="nav-item"><a href="logout.php" class="nav-link">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <h5 class="card-title">Inventory</h5>
                        <p class="card-text">Track and update inventory.</p>
                        <a href="inventory/index.php" class="btn btn-warning">Go</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <h5 class="card-title">Stock</h5>
                        <p class="card-text">Monitor stock levels and movements.</p>
                        <a href="stock/index.php" class="btn btn-success">Go</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow text-center">
                    <div class="card-body">
                        <h5 class="card-title">User Management</h5>
                        <p class="card-text">View and manage users & permissions.</p>
                        <a href="users/list.php" class="btn btn-dark">Go</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-md-6 mx-auto">
                <div class="card shadow text-center">
                    <div class="card-body d-flex flex-column align-items-center">
                        <h5 class="card-title">Logs</h5>
                        <p class="card-text">View system activity logs.</p>
                        <a href="logs.php" class="btn btn-secondary">Go</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</body>

</html>