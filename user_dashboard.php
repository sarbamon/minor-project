<?php
session_start();
include('db.php');

// Redirect to login if unauthorized
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit;
}

$user_email = $_SESSION['user_email'];
$user_name = $_SESSION['user_name'];

// Fetch user bookings
$stmt = $conn->prepare("SELECT * FROM bookings WHERE email = ? ORDER BY id DESC");
$bookings = [];
if ($stmt) {
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $status = trim($row['status'] ?? '');
        if ($status === '' || $status === '-' || strtolower($status) === 'pending') {
            $row['status'] = 'Pending';
        }
        $bookings[] = $row;
    }
    $stmt->close();
}

$active_bookings = array_filter($bookings, function($b) {
    return $b['status'] === 'Pending' || $b['status'] === 'Confirmed';
});

$past_bookings = array_filter($bookings, function($b) {
    return $b['status'] === 'Checked Out' || $b['status'] === 'Cancelled';
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Grand Horizon Resort</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .dashboard-header {
            background: linear-gradient(135deg, #1e3a8a, #0f172a);
            color: white;
            padding: 40px 0;
            border-radius: 0 0 24px 24px;
        }
        .booking-card {
            background: #ffffff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            transition: all 0.2s;
        }
        .booking-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<!-- Navigation Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🏨 Grand Horizon</a>
        <div class="ms-auto d-flex align-items-center gap-3">
            <a href="index.php" class="btn btn-outline-light btn-sm fw-bold">Book Another Room</a>
            <a href="logout.php" class="btn btn-danger btn-sm fw-bold">Sign Out</a>
        </div>
    </div>
</nav>

<!-- User Welcome Header Banner -->
<header class="dashboard-header mb-5 shadow-sm">
    <div class="container">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                <span class="material-icons-outlined fs-2">person</span>
            </div>
            <div>
                <h2 class="fw-bold mb-0">Hello, <?= htmlspecialchars($user_name) ?>!</h2>
                <p class="text-white-50 mb-0">Manage and track your stay history at Grand Horizon</p>
            </div>
        </div>
    </div>
</header>

<!-- Main Portal Body -->
<main class="container mb-5">
    <div class="row g-4">
        <!-- Active / Pending Reservations Section -->
        <div class="col-lg-8">
            <h3 class="fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                <span class="material-icons-outlined text-primary">bed</span> Active Reservations
            </h3>

            <?php if (count($active_bookings) > 0): ?>
                <div class="row g-3">
                    <?php foreach ($active_bookings as $booking): ?>
                        <div class="col-12">
                            <div class="card booking-card p-4">
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-8">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <h5 class="fw-bold text-dark mb-0"><?= htmlspecialchars($booking['room_type']) ?></h5>
                                            <?php
                                            $status = $booking['status'];
                                            $badge = 'bg-warning text-dark';
                                            if ($status === 'Confirmed') $badge = 'bg-success';
                                            ?>
                                            <span class="badge <?= $badge ?> rounded-pill px-3 py-1"><?= $status ?></span>
                                        </div>
                                        <p class="text-muted small mb-2 d-flex align-items-center gap-1">
                                            <span class="material-icons-outlined fs-6">calendar_month</span>
                                            Check-in: <strong><?= htmlspecialchars($booking['check_in']) ?></strong> 
                                            &nbsp;|&nbsp; 
                                            Check-out: <strong><?= htmlspecialchars($booking['check_out']) ?></strong>
                                        </p>
                                        
                                        <!-- Assigned Room Panel -->
                                        <div class="mt-3">
                                            <?php if ($booking['room_number']): ?>
                                                <div class="bg-light border rounded px-3 py-2 text-primary d-inline-flex align-items-center gap-2 small fw-bold">
                                                    <span class="material-icons-outlined fs-6">vpn_key</span>
                                                    Assigned Room: Room <?= intval($booking['room_number']) ?>
                                                </div>
                                            <?php else: ?>
                                                <div class="bg-light border rounded px-3 py-2 text-muted d-inline-flex align-items-center gap-2 small">
                                                    <span class="material-icons-outlined fs-6">hourglass_empty</span>
                                                    Awaiting room assignment from staff
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-4 text-md-end">
                                        <div class="text-muted small">Reference ID</div>
                                        <h6 class="fw-bold text-dark">#<?= intval($booking['id']) ?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm p-5 text-center text-muted">
                    <span class="material-icons-outlined fs-1 mb-2 text-secondary">meeting_room</span>
                    <h5>No Active Reservations</h5>
                    <p class="small mb-0">Ready for a getaway? Book your next stay with us!</p>
                </div>
            <?php endif; ?>

            <!-- Past Bookings Section -->
            <h3 class="fw-bold text-dark mt-5 mb-4 d-flex align-items-center gap-2">
                <span class="material-icons-outlined text-secondary">history</span> Stay History
            </h3>

            <?php if (count($past_bookings) > 0): ?>
                <div class="row g-3">
                    <?php foreach ($past_bookings as $booking): ?>
                        <div class="col-12">
                            <div class="card booking-card border-start border-4 <?= $booking['status'] === 'Checked Out' ? 'border-secondary' : 'border-danger' ?> p-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($booking['room_type']) ?></h6>
                                        <div class="text-muted small">
                                            <?= htmlspecialchars($booking['check_in']) ?> to <?= htmlspecialchars($booking['check_out']) ?>
                                            <?php if ($booking['room_number']): ?>
                                                | Assigned Room: <?= intval($booking['room_number']) ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="badge <?= $booking['status'] === 'Checked Out' ? 'bg-secondary' : 'bg-danger-subtle text-danger' ?> rounded-pill">
                                            <?= htmlspecialchars($booking['status']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm p-4 text-center text-muted">
                    <p class="small mb-0">No past stays found.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar Quick Stats Section -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 20px;">
                <h5 class="fw-bold text-dark mb-3">Stay Account Summary</h5>
                
                <div class="border rounded p-3 mb-3 bg-light">
                    <div class="text-muted small">Total Stays Logged</div>
                    <h3 class="fw-bold text-dark mb-0"><?= count($bookings) ?></h3>
                </div>

                <div class="border rounded p-3 bg-light mb-3">
                    <div class="text-muted small">Active Stays</div>
                    <h3 class="fw-bold text-primary mb-0"><?= count($active_bookings) ?></h3>
                </div>

                <div class="alert alert-info small d-flex gap-2 align-items-start mb-0">
                    <span class="material-icons-outlined fs-5">info</span>
                    <div>
                        To modify dates or request cancellation details, please contact our Front Desk at support@grandhorizon.com.
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>
