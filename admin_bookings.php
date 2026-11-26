<?php
session_start();
include('db.php');

// Redirect back to login if unauthorized
if (!isset($_SESSION['authenticated'])) {
    header("Location: admin_login.php");
    exit;
}

$active_page = 'bookings';

// Logic: Handle Room Cancellations (Secure Prepared Statement)
if (isset($_GET['action']) && $_GET['action'] == 'cancel' && isset($_GET['id'])) {
    $target_id = intval($_GET['id']);
    $stmt = $conn->prepare("UPDATE bookings SET status='Cancelled' WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $target_id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: admin_bookings.php");
    exit;
}

// Logic: Handle Guest Checkout & Automatic Room Dirty marking
if (isset($_GET['action']) && $_GET['action'] == 'checkout' && isset($_GET['id'])) {
    $booking_id = intval($_GET['id']);
    $room_num = null;
    
    // 1. Fetch assigned room number first and close the statement immediately
    $stmt = $conn->prepare("SELECT room_number FROM bookings WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($booking_data = $res->fetch_assoc()) {
            $room_num = $booking_data['room_number'];
        }
        $stmt->close();
    }
    
    // 2. Update booking status to Checked Out on the freed connection
    $update_booking = $conn->prepare("UPDATE bookings SET status='Checked Out' WHERE id=?");
    if ($update_booking) {
        $update_booking->bind_param("i", $booking_id);
        $update_booking->execute();
        $update_booking->close();
    }
    
    // 3. Mark the assigned room as Dirty
    if ($room_num) {
        $update_room = $conn->prepare("UPDATE rooms SET cleaning_status='Dirty' WHERE room_number=?");
        if ($update_room) {
            $update_room->bind_param("i", $room_num);
            $update_room->execute();
            $update_room->close();
        }
    }
    header("Location: admin_bookings.php");
    exit;
}

// Logic: Handle Manual Booking Confirmation & Room Assignment
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_GET['action']) && $_GET['action'] == 'confirm_booking' && isset($_GET['id'])) {
    $booking_id = intval($_GET['id']);
    $room_num = intval($_POST['room_number'] ?? 0);
    
    if ($room_num > 0) {
        $stmt = $conn->prepare("UPDATE bookings SET status='Confirmed', room_number=? WHERE id=?");
        if ($stmt) {
            $stmt->bind_param("ii", $room_num, $booking_id);
            $stmt->execute();
            $stmt->close();
        }
    }
    header("Location: admin_bookings.php");
    exit;
}

// Fetch active bookings (Pending & Confirmed, and empty/dash states)
$active_result = $conn->query("SELECT * FROM bookings WHERE status IN ('Pending', 'Confirmed', '', '-') OR status IS NULL ORDER BY id DESC");

// Fetch archived bookings (Checked Out & Cancelled)
$archived_result = $conn->query("SELECT * FROM bookings WHERE status IN ('Checked Out', 'Cancelled') ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Akieme Admin</title>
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
            <h4 class="fw-bold text-dark mb-1">Bookings & Reservations</h4>
            <p class="text-muted small mb-0">Confirm check-ins, assign clean rooms, and manage customer stays.</p>
        </div>
        <div class="bg-white border rounded px-3 py-2 text-muted small d-flex align-items-center gap-2 shadow-sm">
            <span class="material-icons-outlined fs-6">calendar_today</span>
            <span><?= date('d M Y'); ?></span>
        </div>
    </div>

    <!-- Active Reservations Table Card -->
    <div class="card border-0 shadow-sm p-4 mb-4">
        <h5 class="fw-bold mb-3 text-dark">🔔 Active Reservations</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light text-secondary">
                    <tr>
                        <th>Ref ID</th>
                        <th>Guest Name</th>
                        <th>Room Type</th>
                        <th>Room No</th>
                        <th>Dates</th>
                        <th>Channel</th>
                        <th>Status</th>
                        <th class="text-center" style="min-width: 160px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($active_result && $active_result->num_rows > 0): ?>
                        <?php while($row = $active_result->fetch_assoc()): ?>
                            <tr>
                                <td class="text-muted fw-bold">#<?= intval($row['id']) ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($row['customer_name'] ?? '') ?></td>
                                <td><?= htmlspecialchars($row['room_type'] ?? '') ?></td>
                                <td class="fw-bold text-primary">
                                    <?= $row['room_number'] ? ('Room ' . intval($row['room_number'])) : '<span class="text-muted small">Not Assigned</span>' ?>
                                </td>
                                <td class="small text-muted"><?= htmlspecialchars($row['check_in'] ?? '') ?> to <?= htmlspecialchars($row['check_out'] ?? '') ?></td>
                                <td>
                                    <span class="badge rounded-pill <?= ($row['booking_type'] ?? '') == 'Online' ? 'bg-info text-dark' : 'bg-warning text-dark' ?>">
                                        <?= htmlspecialchars($row['booking_type'] ?? '') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $status = trim($row['status'] ?? '');
                                    if ($status === '' || $status === '-' || strtolower($status) === 'pending') {
                                        $status = 'Pending';
                                    }
                                    $badge = 'bg-warning text-dark';
                                    if ($status === 'Confirmed') $badge = 'bg-success';
                                    ?>
                                    <span class="badge <?= $badge ?>">
                                        <?= htmlspecialchars($status) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?php if($status === 'Pending'): ?>
                                        <div class="d-flex align-items-center gap-2 justify-content-center">
                                            <form method="POST" action="admin_bookings.php?action=confirm_booking&id=<?= intval($row['id']) ?>" class="d-flex align-items-center gap-1">
                                                <select name="room_number" class="form-select form-select-sm" required style="font-size: 11px; padding: 2px 4px; width: 125px;">
                                                    <option value="">Select Room...</option>
                                                    <?php
                                                    $type = $row['room_type'] ?? '';
                                                    if ($type === 'Deluxe Vista Room') {
                                                        $type = 'Normal Room';
                                                    } elseif ($type === 'Executive Horizon Suite') {
                                                        $type = 'Luxury Room';
                                                    }
                                                    $type_escaped = $conn->real_escape_string($type);
                                                    $rooms_res = $conn->query("SELECT room_number, cleaning_status FROM rooms WHERE room_type='$type_escaped' ORDER BY room_number ASC");
                                                    if ($rooms_res) {
                                                        while ($r = $rooms_res->fetch_assoc()) {
                                                            $c_status = $r['cleaning_status'];
                                                            $suffix = ($c_status !== 'Clean') ? " ({$c_status})" : " (Clean)";
                                                            echo "<option value='{$r['room_number']}'>Room {$r['room_number']}{$suffix}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <button type="submit" class="btn btn-success btn-sm fw-bold py-0 px-2" style="font-size: 11px;">Confirm</button>
                                            </form>
                                            <a href="admin_bookings.php?action=cancel&id=<?= intval($row['id']) ?>" 
                                               class="btn btn-outline-danger btn-sm fw-bold px-2 py-0" 
                                               style="font-size: 11px;"
                                               onclick="return confirm('Cancel pending reservation?')">Cancel</a>
                                        </div>
                                    <?php elseif($status === 'Confirmed'): ?>
                                        <div class="d-flex gap-1 justify-content-center">
                                            <a href="admin_bookings.php?action=checkout&id=<?= intval($row['id']) ?>" 
                                               class="btn btn-primary btn-sm fw-bold px-2 py-0" 
                                               style="font-size: 11px;">Checkout</a>
                                            <a href="admin_bookings.php?action=cancel&id=<?= intval($row['id']) ?>" 
                                               class="btn btn-outline-danger btn-sm fw-bold px-2 py-0" 
                                               style="font-size: 11px;"
                                               onclick="return confirm('Cancel reservation transaction?')">Cancel</a>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">No active reservations logged yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Stay History Archives Card -->
    <div class="card border-0 shadow-sm p-4">
        <h5 class="fw-bold mb-3 text-dark">📁 Stay History & Archived Logs</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light text-secondary">
                    <tr>
                        <th>Ref ID</th>
                        <th>Guest Name</th>
                        <th>Room Type</th>
                        <th>Room No</th>
                        <th>Dates</th>
                        <th>Channel</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($archived_result && $archived_result->num_rows > 0): ?>
                        <?php while($row = $archived_result->fetch_assoc()): ?>
                            <tr>
                                <td class="text-muted fw-bold">#<?= intval($row['id']) ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($row['customer_name'] ?? '') ?></td>
                                <td><?= htmlspecialchars($row['room_type'] ?? '') ?></td>
                                <td class="fw-bold text-primary">
                                    <?= $row['room_number'] ? ('Room ' . intval($row['room_number'])) : '<span class="text-muted small">Not Assigned</span>' ?>
                                </td>
                                <td class="small text-muted"><?= htmlspecialchars($row['check_in'] ?? '') ?> to <?= htmlspecialchars($row['check_out'] ?? '') ?></td>
                                <td>
                                    <span class="badge rounded-pill <?= ($row['booking_type'] ?? '') == 'Online' ? 'bg-info text-dark' : 'bg-warning text-dark' ?>">
                                        <?= htmlspecialchars($row['booking_type'] ?? '') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $status = trim($row['status'] ?? '');
                                    $badge = 'bg-secondary';
                                    if ($status === 'Cancelled') $badge = 'bg-danger';
                                    ?>
                                    <span class="badge <?= $badge ?>">
                                        <?= htmlspecialchars($status) ?>
                                    </span>
                                </td>
                                <td class="text-center text-muted small">-</td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">No archived stay history found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $conn->close(); ?>
</body>
</html>
