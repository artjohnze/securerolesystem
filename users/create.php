<?php
session_start();
require "../db.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: ../access_denied.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $role);

    if ($stmt->execute()) {
        $user_id = $conn->insert_id;

        // Insert permissions
        $can_inventory = isset($_POST["can_inventory"]) ? 1 : 0;
        $can_stock = isset($_POST["can_stock"]) ? 1 : 0;

        $stmt2 = $conn->prepare("INSERT INTO permissions (user_id, can_inventory, can_stock) VALUES (?, ?, ?)");
        $stmt2->bind_param("iii", $user_id, $can_inventory, $can_stock);
        $stmt2->execute();

        header("Location: list.php?success=1");
        exit;
    } else {
        $error = "Error: " . $stmt->error;
    }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create User</title>
    <link rel="stylesheet" href="../css/style.css">

    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Rule-Based System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="../dashboard.php" class="nav-link">Dashboard</a></li>
                    <li class="nav-item"><a href="../inventory/index.php" class="nav-link">Inventory</a></li>
                    <li class="nav-item"><a href="../stock/index.php" class="nav-link">Stock</a></li>
                    <li class="nav-item"><a href="list.php" class="nav-link">Users</a></li>
                    <li class="nav-item"><a href="../logout.php" class="nav-link">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Create User Form -->
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">➕ Create New User</h4>
            </div>
            <div class="card-body">
                <?php if (isset($error)) { ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php } ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="staff">Staff</option>
                            <option value="manager">Manager</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Permissions</label><br>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="can_inventory" id="inventory">
                            <label class="form-check-label" for="inventory">Inventory Tracking</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="can_stock" id="stock">
                            <label class="form-check-label" for="stock">Stock Management</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">Create User</button>
                    <a href="list.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>