<?php
session_start();
require "../db.php";

if (!isset($_SESSION["user_id"])) die("Login required");

// Check permission
$user_id = $_SESSION["user_id"];
$role = $_SESSION["role"];
$perm = $conn->query("SELECT * FROM permissions WHERE user_id=$user_id")->fetch_assoc();
if ($role != "admin" && !$perm["can_stock"]) {
    header("Location: ../access_denied.php");
    exit;
}

// Handle CRUD actions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["add"])) {
        $name = $_POST["name"];
        $quantity = $_POST["quantity"];
        $stmt = $conn->prepare("INSERT INTO inventory (name, quantity) VALUES (?, ?)");
        $stmt->bind_param("si", $name, $quantity);
        $stmt->execute();
        $conn->query("INSERT INTO logs (user_id, action) VALUES ($user_id, 'Added stock $name')");
    }

    if (isset($_POST["update"])) {
        $id = $_POST["id"];
        $quantity = $_POST["quantity"];
        $stmt = $conn->prepare("UPDATE inventory SET quantity=? WHERE id=?");
        $stmt->bind_param("ii", $quantity, $id);
        $stmt->execute();
        $conn->query("INSERT INTO logs (user_id, action) VALUES ($user_id, 'Updated stock ID $id')");
    }

    if (isset($_POST["delete"])) {
        $id = $_POST["id"];
        $stmt = $conn->prepare("DELETE FROM inventory WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $conn->query("INSERT INTO logs (user_id, action) VALUES ($user_id, 'Deleted stock ID $id')");
    }
}

$result = $conn->query("SELECT * FROM inventory");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Stock Management</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
                    <li class="nav-item"><a href="index.php" class="nav-link active">Stock</a></li>
                    <li class="nav-item"><a href="../users/list.php" class="nav-link">Users</a></li>
                    <li class="nav-item"><a href="../logout.php" class="nav-link">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="container mt-4">
        <h2 class="mb-3">Stock Management</h2>

        <!-- Add Stock Form -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <h5 class="card-title">Add New Stock</h5>
                <form method="POST" class="row g-2">
                    <div class="col-md-5">
                        <input type="text" name="name" class="form-control" placeholder="Item Name" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="quantity" class="form-control" placeholder="Quantity" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="add" class="btn btn-success w-100">Add</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Current Stock Table -->
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">Current Stock</h5>
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Quantity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $row["id"]; ?></td>
                                <td><?php echo $row["name"]; ?></td>
                                <td><?php echo $row["quantity"]; ?></td>
                                <td>
                                    <!-- Update -->
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                                        <input type="number" name="quantity" value="<?php echo $row["quantity"]; ?>" class="form-control d-inline w-25">
                                        <button type="submit" name="update" class="btn btn-warning btn-sm">Update</button>
                                    </form>

                                    <!-- Delete -->
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this item?')">
                                        <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                                        <button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>