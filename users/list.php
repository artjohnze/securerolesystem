<?php
session_start();
require "../db.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: ../access_denied.php");
    exit;
}

// Handle delete
if (isset($_GET["delete"])) {
    $id = (int) $_GET["delete"];
    $conn->query("DELETE FROM users WHERE id=$id");
    $conn->query("INSERT INTO logs (user_id, action) VALUES ({$_SESSION['user_id']}, 'Deleted user ID $id')");
    header("Location: list.php");
    exit;
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $role = $_POST["role"];
    $can_inventory = isset($_POST["can_inventory"]) ? 1 : 0;
    $can_stock = isset($_POST["can_stock"]) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
    $stmt->bind_param("si", $role, $id);
    $stmt->execute();

    $check = $conn->query("SELECT * FROM permissions WHERE user_id=$id");
    if ($check->num_rows > 0) {
        $stmt2 = $conn->prepare("UPDATE permissions SET can_inventory=?, can_stock=? WHERE user_id=?");
        $stmt2->bind_param("iii", $can_inventory, $can_stock, $id);
        $stmt2->execute();
    } else {
        $stmt2 = $conn->prepare("INSERT INTO permissions (user_id, can_inventory, can_stock) VALUES (?, ?, ?)");
        $stmt2->bind_param("iii", $id, $can_inventory, $can_stock);
        $stmt2->execute();
    }

    $conn->query("INSERT INTO logs (user_id, action) VALUES ({$_SESSION['user_id']}, 'Updated user ID $id')");
    header("Location: list.php");
    exit;
}

// Fetch users
$res = $conn->query("SELECT users.*, permissions.can_inventory, permissions.can_stock 
                     FROM users 
                     LEFT JOIN permissions ON users.id = permissions.user_id");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Management</title>
    <link rel="stylesheet" href="../css/style.css">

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
                    <li class="nav-item"><a href="list.php" class="nav-link active">Users</a></li>
                    <li class="nav-item"><a href="../logs.php" class="nav-link">Logs</a></li>
                    <li class="nav-item"><a href="../logout.php" class="nav-link">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- User Management Card -->
    <div class="container mt-5">
        <div class="card shadow-lg">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">User Management</h4>
                <a href="create.php" class="btn btn-light btn-sm">➕ Create New User</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Inventory Access</th>
                                <th>Stock Access</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $res->fetch_assoc()) { ?>
                                <tr>
                                    <form method="POST">
                                        <td class="text-center">
                                            <?php echo $row["id"]; ?>
                                            <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                                        </td>
                                        <td><?php echo htmlspecialchars($row["username"]); ?></td>
                                        <td>
                                            <select class="form-select form-select-sm" name="role">
                                                <option value="staff" <?php if ($row["role"] == "staff") echo "selected"; ?>>Staff</option>
                                                <option value="manager" <?php if ($row["role"] == "manager") echo "selected"; ?>>Manager</option>
                                                <option value="admin" <?php if ($row["role"] == "admin") echo "selected"; ?>>Admin</option>
                                            </select>
                                        </td>
                                        <td class="text-center">
                                            <input class="form-check-input" type="checkbox" name="can_inventory" <?php if ($row["can_inventory"]) echo "checked"; ?>>
                                        </td>
                                        <td class="text-center">
                                            <input class="form-check-input" type="checkbox" name="can_stock" <?php if ($row["can_stock"]) echo "checked"; ?>>
                                        </td>
                                        <td class="text-center">
                                            <button type="submit" class="btn btn-success btn-sm">💾 Save</button>
                                            <?php if ($row["role"] != "admin") { ?>
                                                <a href="?delete=<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')">🗑 Delete</a>
                                            <?php } ?>
                                        </td>
                                    </form>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>