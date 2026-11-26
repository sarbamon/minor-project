<?php
session_start();
include('db.php');

// Redirect back to login if unauthorized
if (!isset($_SESSION['authenticated'])) {
    header("Location: admin_login.php");
    exit;
}

$active_page = 'walkin';

// Logic: Handle Direct Front Desk Offline Walk-ins (Secure Input Validation & Prepared Statement)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['offline_booking'])) {
    $name = trim($_POST['customer_name'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $room_type = trim($_POST['room_type'] ?? '');
    $check_in = trim($_POST['check_in'] ?? '');
    $check_out = trim($_POST['check_out'] ?? '');
    
    // Check for required inputs
    if (empty($name) || !$email || empty($room_type) || empty($check_in) || empty($check_out)) {
        echo "<script>
                alert('Error: Please fill out all fields with valid details (including a valid email address)!');
                window.history.back();
              </script>";
        exit;
    }
    
    // 🔴 Date validation
    $today = date('Y-m-d');
    if ($check_in < $today) {
        echo "<script>
                alert('Error: Check-In date cannot be in the past!');
                window.history.back();
              </script>";
        exit;
    }
    if ($check_out < $check_in) {
        echo "<script>
                alert('Error: Check-Out date cannot be earlier than your Check-In date!');
                window.history.back();
              </script>";
        exit;
    }
    
    // Inserts as 'Pending' so receptionist can manually assign a room in admin_bookings.php
    $stmt = $conn->prepare("INSERT INTO bookings (customer_name, email, room_type, check_in, check_out, booking_type, status) VALUES (?, ?, ?, ?, ?, 'Offline', 'Pending')");
    if ($stmt) {
        $stmt->bind_param("sssss", $name, $email, $room_type, $check_in, $check_out);
        if ($stmt->execute()) {
            $stmt->close();
            // Redirect straight to bookings page so they can assign a room
            header("Location: admin_bookings.php");
            exit;
        } else {
            echo "System Write Fault: " . htmlspecialchars($stmt->error);
            exit;
        }
    } else {
        echo "Database Preparation Error: " . htmlspecialchars($conn->error);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Front-Desk Walk-In - Akieme Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<!-- Sidebar Include -->
<?php include('admin_sidebar.php'); ?>

<div class="main-content">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Front-Desk Walk-In Entry</h4>
            <p class="text-muted small mb-0">Manually log offline walk-in guests directly into the reservation registry.</p>
        </div>
        <div class="bg-white border rounded px-3 py-2 text-muted small d-flex align-items-center gap-2 shadow-sm">
            <span class="material-icons-outlined fs-6">calendar_today</span>
            <span><?= date('d M Y'); ?></span>
        </div>
    </div>

    <div class="row justify-content-start">
        <div class="col-lg-6 col-md-8">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold border-bottom pb-2 mb-3 text-dark">Log Offline Guest Reservation</h5>
                <form method="POST" action="admin_walkin.php">
                    <input type="hidden" name="offline_booking" value="1">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Guest Full Name</label>
                        <input type="text" class="form-control form-control-sm" name="customer_name" placeholder="John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Contact Email</label>
                        <input type="email" class="form-control form-control-sm" name="email" placeholder="john@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Accommodation Class</label>
                        <select class="form-select form-select-sm" name="room_type">
                            <option value="Normal Room">Normal Room</option>
                            <option value="Luxury Room">Luxury Room</option>
                        </select>
                    </div>
                    <div class="row g-2 mb-4">
                        <div class="col">
                            <label class="form-label small fw-bold text-muted">Check-In</label>
                            <input type="date" class="form-control form-control-sm" name="check_in" min="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col">
                            <label class="form-label small fw-bold text-muted">Check-Out</label>
                            <input type="date" class="form-control form-control-sm" name="check_out" min="<?= date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">Log Desk Booking & Continue</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $conn->close(); ?>
</body>
</html>
