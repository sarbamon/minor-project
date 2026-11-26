<?php
session_start();
include('db.php');

// Redirect back to login if unauthorized
if (!isset($_SESSION['authenticated'])) {
    header("Location: admin_login.php");
    exit;
}

$active_page = 'housekeeping';

// Logic: Handle Housekeeping Toggles (Clean -> Dirty -> Cleaning -> Clean)
if (isset($_GET['action']) && $_GET['action'] == 'toggle_cleaning' && isset($_GET['room'])) {
    $room_num = intval($_GET['room']);
    $current_status = '';
    
    // 1. Fetch current status and close statement immediately
    $stmt = $conn->prepare("SELECT cleaning_status FROM rooms WHERE room_number=?");
    if ($stmt) {
        $stmt->bind_param("i", $room_num);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($room_data = $res->fetch_assoc()) {
            $current_status = $room_data['cleaning_status'];
        }
        $stmt->close();
    }
    
    // 2. Perform the update query on the freed connection
    if ($current_status !== '') {
        $next_status = 'Clean';
        if ($current_status === 'Clean') {
            $next_status = 'Dirty';
        } elseif ($current_status === 'Dirty') {
            $next_status = 'Cleaning';
        } elseif ($current_status === 'Cleaning') {
            $next_status = 'Clean';
        }
        
        $update_stmt = $conn->prepare("UPDATE rooms SET cleaning_status=? WHERE room_number=?");
        if ($update_stmt) {
            $update_stmt->bind_param("si", $next_status, $room_num);
            $update_stmt->execute();
            $update_stmt->close();
        }
    }
    header("Location: admin_housekeeping.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Housekeeping & Rooms - Akieme Admin</title>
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
            <h4 class="fw-bold text-dark mb-1">Housekeeping Management</h4>
            <p class="text-muted small mb-0">Monitor cleaning statuses of all 15 property rooms and toggle their maintenance cycles.</p>
        </div>
        <div class="bg-white border rounded px-3 py-2 text-muted small d-flex align-items-center gap-2 shadow-sm">
            <span class="material-icons-outlined fs-6">calendar_today</span>
            <span><?= date('d M Y'); ?></span>
        </div>
    </div>

    <!-- 🧹 Rooms & Housekeeping Control Center Card -->
    <div class="card border-0 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold text-dark mb-0">Property Inventory (15 Rooms)</h5>
            <span class="badge bg-light text-secondary border">Click on any card to cycle its cleaning state</span>
        </div>
        
        <div class="row g-3">
            <?php
            $rooms_query = $conn->query("SELECT * FROM rooms ORDER BY room_number ASC");
            if ($rooms_query && $rooms_query->num_rows > 0) {
                while ($room = $rooms_query->fetch_assoc()) {
                    $num = intval($room['room_number']);
                    $type = htmlspecialchars($room['room_type']);
                    $c_status = htmlspecialchars($room['cleaning_status']);
                    
                    // Styling based on cleaning status
                    $bg_class = 'bg-success-subtle border-success text-success';
                    $status_icon = 'check_circle';
                    if ($c_status === 'Dirty') {
                        $bg_class = 'bg-danger-subtle border-danger text-danger';
                        $status_icon = 'warning';
                    } elseif ($c_status === 'Cleaning') {
                        $bg_class = 'bg-primary-subtle border-primary text-primary';
                        $status_icon = 'autorenew';
                    }
                    
                    // Check if room is currently occupied (has an active Confirmed booking)
                    $occ_check = $conn->query("SELECT customer_name FROM bookings WHERE room_number=$num AND status='Confirmed'");
                    $is_occupied = ($occ_check && $occ_check->num_rows > 0);
                    $occupied_text = $is_occupied ? '<span class="badge bg-dark text-white ms-1">Occupied</span>' : '<span class="badge bg-light text-secondary border ms-1">Vacant</span>';
                    
                    echo "<div class='col-md-3 col-sm-6 col-12'>";
                    echo "<a href='admin_housekeeping.php?action=toggle_cleaning&room={$num}' class='text-decoration-none'>";
                    echo "<div class='card border p-3 text-center h-100 transition-all shadow-sm' style='cursor: pointer;'>";
                    echo "<div class='small fw-bold text-dark'>Room {$num}</div>";
                    echo "<div class='text-muted' style='font-size: 11px; margin-bottom: 6px;'>{$type}</div>";
                    echo "<div class='d-flex align-items-center justify-content-center gap-1 py-1 rounded {$bg_class}' style='font-size: 12px; font-weight: 600;'>";
                    echo "<span class='material-icons-outlined' style='font-size: 14px;'>{$status_icon}</span>";
                    echo "<span>{$c_status}</span>";
                    echo "</div>";
                    echo "<div class='mt-2' style='font-size: 11px;'>{$occupied_text}</div>";
                    echo "</div>";
                    echo "</a>";
                    echo "</div>";
                }
            }
            ?>
        </div>
    </div>
</div>

<?php $conn->close(); ?>
</body>
</html>
