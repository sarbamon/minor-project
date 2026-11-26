<?php
session_start();
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Sanitize and validate inputs
    $name = trim($_POST['customer_name'] ?? '');
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $room_type = trim($_POST['room_type'] ?? '');
    $check_in = trim($_POST['check_in'] ?? '');
    $check_out = trim($_POST['check_out'] ?? '');
    $booking_type = trim($_POST['booking_type'] ?? 'Online');

    // Check for required inputs
    if (empty($name) || !$email || empty($room_type) || empty($check_in) || empty($check_out)) {
        echo "<script>
                alert('Error: Please fill out all fields with valid details (including a valid email address)!');
                window.history.back();
              </script>";
        exit;
    }

    // 🔴 Past Dates validation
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

    // 2. Insert data using MySQLi Prepared Statements (XAMPP compatible)
    $stmt = $conn->prepare("INSERT INTO bookings (customer_name, email, room_type, check_in, check_out, booking_type, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
    
    if ($stmt) {
        $stmt->bind_param("ssssss", $name, $email, $room_type, $check_in, $check_out, $booking_type);
        
        if ($stmt->execute()) {
            $redirect_url = isset($_SESSION['user_id']) ? 'user_dashboard.php' : 'index.php';
            echo "<script>
                    alert('Online Reservation Request Sent! Your booking is pending staff confirmation and room assignment.');
                    window.location.href='{$redirect_url}';
                  </script>";
        } else {
            echo "System Write Fault: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    } else {
        echo "Database Preparation Error: " . htmlspecialchars($conn->error);
    }
}
$conn->close();
?>