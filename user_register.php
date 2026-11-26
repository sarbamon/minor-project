<?php
session_start();
include('db.php');

// If already logged in, redirect to index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($name) || !$email || empty($password)) {
        $error = "Please fill in all fields with valid details.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();
            if ($stmt->num_rows > 0) {
                $error = "This email is already registered. Please login instead.";
            } else {
                $stmt->close();
                // Register user
                $hashed_pass = password_hash($password, PASSWORD_BCRYPT);
                $register_stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                if ($register_stmt) {
                    $register_stmt->bind_param("sss", $name, $email, $hashed_pass);
                    if ($register_stmt->execute()) {
                        $success = "Registration successful! Redirecting to login page...";
                        echo "<script>
                                setTimeout(function() {
                                    window.location.href = 'user_login.php';
                                }, 2000);
                              </script>";
                    } else {
                        $error = "Something went wrong. Please try again.";
                    }
                    $register_stmt->close();
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration - Grand Horizon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), 
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80') no-repeat center center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            border: none;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card register-card shadow-lg p-4">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark">Join Grand Horizon</h3>
                    <p class="text-muted small">Create an account to track your stays</p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success py-2 small"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <form method="POST" action="user_register.php">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Name</label>
                        <input type="text" class="form-control" name="name" required placeholder="John Doe">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Email Address</label>
                        <input type="email" class="form-control" name="email" required placeholder="john@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" class="form-control" name="password" required placeholder="Min. 6 characters">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Confirm Password</label>
                        <input type="password" class="form-control" name="confirm_password" required placeholder="Re-type password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">Sign Up</button>
                </form>

                <div class="text-center mt-3 small">
                    <span class="text-muted">Already have an account?</span>
                    <a href="user_login.php" class="text-primary fw-bold text-decoration-none ms-1">Log In</a>
                </div>

                <div class="text-center mt-3">
                    <a href="index.php" class="text-muted small text-decoration-none">← Back to Main Website</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
