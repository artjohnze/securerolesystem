<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["role"] = $user["role"];
        // Log login event
        $conn->query("INSERT INTO logs (user_id, action) VALUES ({$user['id']}, 'Logged in')");
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center" style="height:100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-lg mb-4">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Login</h4>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($error)) { ?>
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
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                    </div>
                </div>
                <!-- Demo Accounts Section -->
                <div class="card border-info shadow-sm">
                    <div class="card-header bg-info text-white text-center">
                        <strong>Demo Accounts</strong>
                    </div>
                    <div class="card-body p-3">
                        <div class="mb-2">
                            <span class="badge bg-dark">Admin</span><br>
                            <span class="text-muted">Username:</span> <span class="fw-bold">admin</span><br>
                            <span class="text-muted">Password:</span> <span class="fw-bold">admin</span>
                        </div>
                        <div class="mb-2">
                            <span class="badge bg-secondary">Staff</span><br>
                            <span class="text-muted">Username:</span> <span class="fw-bold">staff</span><br>
                            <span class="text-muted">Password:</span> <span class="fw-bold">staff</span>
                        </div>
                        <div>
                            <span class="badge bg-warning text-dark">Manager</span><br>
                            <span class="text-muted">Username:</span> <span class="fw-bold">manager</span><br>
                            <span class="text-muted">Password:</span> <span class="fw-bold">manager</span>
                        </div>
                    </div>
                </div>
                <!-- End Demo Accounts Section -->
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
    </div>
</body>

</html>