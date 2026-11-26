<?php
$host = "localhost";
$user = "root";       // Default XAMPP username
$password = "";       // Default XAMPP password is empty
$dbname = "hotel_db"; 

// Create connection to MySQL
$conn = new mysqli($host, $user, $password);

// Check connection
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$conn->query("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

// Select database
$conn->select_db($dbname);

// Create rooms table
$conn->query("CREATE TABLE IF NOT EXISTS rooms (
    room_number INT PRIMARY KEY,
    room_type VARCHAR(50) NOT NULL,
    cleaning_status VARCHAR(50) DEFAULT 'Clean'
)");

// Seed rooms if empty
$room_check = $conn->query("SELECT COUNT(*) as total FROM rooms");
$room_count = $room_check ? intval($room_check->fetch_assoc()['total']) : 0;
if ($room_count == 0) {
    $conn->query("INSERT INTO rooms (room_number, room_type, cleaning_status) VALUES
        (101, 'Luxury Room', 'Clean'),
        (102, 'Luxury Room', 'Clean'),
        (103, 'Luxury Room', 'Clean'),
        (104, 'Luxury Room', 'Clean'),
        (201, 'Normal Room', 'Clean'),
        (202, 'Normal Room', 'Clean'),
        (203, 'Normal Room', 'Clean'),
        (204, 'Normal Room', 'Clean'),
        (205, 'Normal Room', 'Clean'),
        (206, 'Normal Room', 'Clean'),
        (207, 'Normal Room', 'Clean'),
        (208, 'Normal Room', 'Clean'),
        (209, 'Normal Room', 'Clean'),
        (210, 'Normal Room', 'Clean'),
        (211, 'Normal Room', 'Clean')");
}

// Create bookings table
$conn->query("CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    room_type VARCHAR(50) NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    booking_type VARCHAR(50) DEFAULT 'Online',
    status VARCHAR(50) DEFAULT 'Pending',
    room_number INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Check if room_number column exists in bookings (in case migrating from old table)
$check_column = $conn->query("SHOW COLUMNS FROM bookings LIKE 'room_number'");
if ($check_column && $check_column->num_rows == 0) {
    $conn->query("ALTER TABLE bookings ADD COLUMN room_number INT NULL AFTER status");
}

// Check if booking_type column exists in bookings (in case migrating from old table)
$check_booking_type = $conn->query("SHOW COLUMNS FROM bookings LIKE 'booking_type'");
if ($check_booking_type && $check_booking_type->num_rows == 0) {
    $conn->query("ALTER TABLE bookings ADD COLUMN booking_type VARCHAR(50) DEFAULT 'Online' AFTER check_out");
}

// Create users table for customer portal
$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Migrate status column from ENUM to VARCHAR to support 'Checked Out' status dynamically
$conn->query("ALTER TABLE bookings MODIFY COLUMN status VARCHAR(50) DEFAULT 'Pending'");
?>