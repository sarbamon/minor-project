<?php
session_start();
// Quick hardcoded credentials for student project validation
$admin_user = "admin";
$admin_pass = "hotel123";

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST['username'] === $admin_user && $_POST['password'] === $admin_pass) {
        $_SESSION['authenticated'] = true;
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Portal Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-secondary d-flex align-items-center" style="height: 100vh;">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-lg border-0 p-4">
                <h3 class="text-center fw-bold mb-4">Staff Portal</h3>
                <?php if($error): ?>
                    <div class="alert alert-danger small py-2"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-bold">Authenticate</button>
                </form>
                <div class="text-center mt-3">
                    <a href="index.php" class="text-muted small text-decoration-none">← Back to Main Website</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>