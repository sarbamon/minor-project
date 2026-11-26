<?php
session_start();
include('db.php');

// Redirect back to login if unauthorized
if (!isset($_SESSION['authenticated'])) {
    header("Location: admin_login.php");
    exit;
}

$active_page = 'dashboard';

// Calculate Metrics dynamically from database counts
$res_pending = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Pending' OR status='' OR status IS NULL OR status='-'");
$total_pending = $res_pending ? intval($res_pending->fetch_assoc()['total']) : 0;

$res_confirmed = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status='Confirmed'");
$total_confirmed = $res_confirmed ? intval($res_confirmed->fetch_assoc()['total']) : 0;

$res_dirty = $conn->query("SELECT COUNT(*) as total FROM rooms WHERE cleaning_status='Dirty'");
$total_dirty = $res_dirty ? intval($res_dirty->fetch_assoc()['total']) : 0;

$res_cleaning = $conn->query("SELECT COUNT(*) as total FROM rooms WHERE cleaning_status='Cleaning'");
$total_cleaning = $res_cleaning ? intval($res_cleaning->fetch_assoc()['total']) : 0;

$res_clean = $conn->query("SELECT COUNT(*) as total FROM rooms WHERE cleaning_status='Clean'");
$total_clean = $res_clean ? intval($res_clean->fetch_assoc()['total']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics & Reports - Akieme Admin</title>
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
            <h4 class="fw-bold text-dark mb-1">Analytics Dashboard</h4>
            <p class="text-muted small mb-0">Overview of property performance, reservations volume, and housekeeping states.</p>
        </div>
        <div class="bg-white border rounded px-3 py-2 text-muted small d-flex align-items-center gap-2 shadow-sm">
            <span class="material-icons-outlined fs-6">calendar_today</span>
            <span><?= date('d M Y'); ?></span>
        </div>
    </div>

    <!-- Metrics Cards Row -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="metric-title">Pending Confirmations</div>
                <div class="metric-value text-warning"><?= $total_pending ?></div>
                <span class="text-warning small fw-bold">Awaiting Room Assignment</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="metric-title">Occupied Rooms</div>
                <div class="metric-value text-success"><?= $total_confirmed ?></div>
                <span class="text-success small fw-bold">Checked In / Confirmed</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="metric-title">Clean Rooms</div>
                <div class="metric-value text-info"><?= $total_clean ?></div>
                <span class="text-info small fw-bold">Ready for Guests</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="metric-title">Dirty Rooms</div>
                <div class="metric-value text-danger"><?= $total_dirty ?></div>
                <span class="text-danger small fw-bold">Needs Housekeeping</span>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h6 class="fw-bold text-dark mb-3">Booking Volume Trends</h6>
                <div style="height: 320px; position: relative;">
                    <canvas id="trendsChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h6 class="fw-bold text-dark mb-3">Housekeeping Room Status</h6>
                <div style="height: 320px; position: relative;">
                    <canvas id="mixChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Graph 1: Line Area Graph Engine
const trendsCtx = document.getElementById('trendsChart').getContext('2d');
new Chart(trendsCtx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'This Year Volume',
            data: [180, 320, 510, 640, 480, 420, 390, 350, 410, 520, 480, 610],
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37, 99, 235, 0.05)',
            fill: true,
            tension: 0.4
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
});

// Graph 2: Doughnut Component Mixer
const mixCtx = document.getElementById('mixChart').getContext('2d');
new Chart(mixCtx, {
    type: 'doughnut',
    data: {
        labels: ['Clean Rooms', 'Cleaning', 'Dirty Rooms'],
        datasets: [{
            data: [<?= (int)$total_clean ?>, <?= (int)$total_cleaning ?>, <?= (int)$total_dirty ?>],
            backgroundColor: ['#22c55e', '#3b82f6', '#ef4444'],
            borderWidth: 0
        }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
});
</script>

<?php $conn->close(); ?>
</body>
</html>