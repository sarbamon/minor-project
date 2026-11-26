<div class="sidebar">
    <div class="sidebar-brand">
        <span class="material-icons-outlined text-primary">layers</span> Akieme
    </div>
    <ul class="sidebar-menu">
        <li class="sidebar-item <?= ($active_page === 'dashboard') ? 'active' : '' ?>">
            <a href="admin_dashboard.php"><span class="material-icons-outlined">dashboard</span> Analytics</a>
        </li>
        <li class="sidebar-item <?= ($active_page === 'bookings') ? 'active' : '' ?>">
            <a href="admin_bookings.php"><span class="material-icons-outlined">book_online</span> Bookings</a>
        </li>
        <li class="sidebar-item <?= ($active_page === 'housekeeping') ? 'active' : '' ?>">
            <a href="admin_housekeeping.php"><span class="material-icons-outlined">clean_hands</span> Housekeeping</a>
        </li>
        <li class="sidebar-item <?= ($active_page === 'walkin') ? 'active' : '' ?>">
            <a href="admin_walkin.php"><span class="material-icons-outlined">desk</span> Walk-In Entry</a>
        </li>
        <li class="sidebar-item">
            <a href="index.php" target="_blank"><span class="material-icons-outlined">language</span> Public Site</a>
        </li>
        <li class="sidebar-item mt-5">
            <a href="logout.php" class="text-danger"><span class="material-icons-outlined text-danger">logout</span> Sign Out</a>
        </li>
    </ul>
</div>
