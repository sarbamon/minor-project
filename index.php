<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Horizon Resort - Experience Goa Like Never Before</title>
    <!-- Modern Bootstrap CSS for instant sleek styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Outfit & Playfair Display for premium luxury look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <!-- Material Icons Outlined -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
    <style>
        :root {
            --primary-color: #dd2222;
            --primary-hover: #bb1111;
            --dark-color: #0f172a;
            --light-color: #f8fafc;
            --serif-font: 'Playfair Display', serif;
            --sans-font: 'Outfit', sans-serif;
        }

        body {
            font-family: var(--sans-font);
            background-color: var(--light-color);
            color: var(--dark-color);
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .font-serif {
            font-family: var(--serif-font);
        }

        /* Sticky Glassmorphism Navbar */
        .navbar {
            background-color: rgba(15, 23, 42, 0.9) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 16px 0;
            transition: all 0.3s ease;
        }
        .navbar-brand {
            font-family: var(--serif-font);
            font-weight: 700;
            font-size: 24px;
            letter-spacing: 0.5px;
            color: #ffffff !important;
        }
        .nav-link {
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: rgba(255, 255, 255, 0.85) !important;
            transition: color 0.2s ease;
        }
        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        /* Hero Banner Section (Radisson Style) */
        .hero-section {
            position: relative;
            height: 85vh;
            background: linear-gradient(rgba(15, 23, 42, 0.4), rgba(15, 23, 42, 0.45)), 
                        url('https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1800&q=80') no-repeat center center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            padding: 0 15px;
        }
        .hero-content {
            max-width: 800px;
            z-index: 2;
            margin-bottom: 40px;
        }
        .hero-title {
            font-size: 3.8rem;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 16px;
            text-shadow: 0 4px 15px rgba(15, 23, 42, 0.4);
        }
        @media (max-width: 768px) {
            .hero-title { font-size: 2.3rem; }
        }
        .hero-subtitle {
            font-size: 1.25rem;
            font-weight: 300;
            margin-bottom: 32px;
            color: rgba(255, 255, 255, 0.95);
            text-shadow: 0 2px 8px rgba(15, 23, 42, 0.4);
        }
        .btn-red {
            background-color: var(--primary-color);
            color: white;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 14px 40px;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(221, 34, 34, 0.2);
        }
        .btn-red:hover {
            background-color: var(--primary-hover);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(221, 34, 34, 0.4);
        }

        /* Floating Booking Widget */
        .search-widget-container {
            position: relative;
            margin-top: -65px;
            z-index: 10;
            padding: 0 15px;
        }
        .search-widget {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(15, 23, 42, 0.08);
            padding: 28px 32px;
            border: 1px solid rgba(226, 232, 240, 0.85);
        }
        .search-field-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            margin-bottom: 8px;
            display: block;
        }
        .search-input {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 14px;
            font-weight: 500;
            color: var(--dark-color);
            width: 100%;
            background-color: #ffffff;
            transition: all 0.2s ease;
        }
        .search-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(221, 34, 34, 0.1);
            outline: none;
        }

        /* Room Cards Styling */
        .room-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .room-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px rgba(15, 23, 42, 0.06) !important;
        }
        .room-card-img-wrapper {
            position: relative;
            height: 250px;
            overflow: hidden;
        }
        .room-card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .room-card:hover .room-card-img {
            transform: scale(1.05);
        }
        .room-card-body {
            padding: 24px;
        }
        .room-card-title {
            font-weight: 700;
            font-size: 20px;
            margin-bottom: 8px;
        }
        .room-card-specs {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 16px;
        }
        .room-card-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary-color);
        }

        /* Amenities icons */
        .amenity-icon-wrapper {
            width: 54px;
            height: 54px;
            background-color: rgba(221, 34, 34, 0.08);
            color: var(--primary-color);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
            transition: all 0.2s ease;
        }
        .amenity-card:hover .amenity-icon-wrapper {
            background-color: var(--primary-color);
            color: #ffffff;
            transform: scale(1.05);
        }
    </style>
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <span class="material-icons-outlined text-danger">apartment</span>
            <span>GRAND HORIZON</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-3">
                <li class="nav-item"><a class="nav-link" href="#rooms">Our Suites</a></li>
                <li class="nav-item"><a class="nav-link" href="#amenities">Amenities</a></li>
                <li class="nav-item"><a class="nav-link" href="#resort">The Resort</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-white-50 small">Welcome, <strong class="text-white"><?= htmlspecialchars($_SESSION['user_name']) ?></strong></span>
                    <a href="user_dashboard.php" class="btn btn-outline-light btn-sm fw-bold px-3 py-1">My Bookings</a>
                    <a href="logout.php" class="btn btn-danger btn-sm fw-bold px-3 py-1">Log Out</a>
                <?php else: ?>
                    <a href="user_login.php" class="btn btn-danger btn-sm fw-bold px-3 py-1">Login / Register</a>
                    <a href="admin_login.php" class="btn btn-outline-light btn-sm fw-bold px-3 py-1">Staff Portal</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section (Goa Theme matching Radisson Blu reference) -->
<header class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">Experience Goa like never before</h1>
        <p class="hero-subtitle">Relax by the sea and enjoy a serene stay at Grand Horizon Resort Goa.</p>
        <a href="#book-section" class="btn btn-red shadow">Book Now</a>
    </div>
</header>

<!-- Floating Booking Widget Container -->
<div id="book-section" class="container search-widget-container">
    <form id="bookingForm" action="process_booking.php" method="POST">
        <!-- Hidden booking type identify online guest -->
        <input type="hidden" name="booking_type" value="Online">
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Session variables to auto-fill for logged-in user -->
            <input type="hidden" name="customer_name" value="<?= htmlspecialchars($_SESSION['user_name']) ?>">
            <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['user_email']) ?>">
        <?php endif; ?>

        <div class="search-widget">
            <div class="row g-3">
                <div class="col-lg-3 col-md-6">
                    <label class="search-field-label">Accommodation Suite</label>
                    <select class="search-input" name="room_type">
                        <option value="Normal Room">Normal Room (₹2,499/N)</option>
                        <option value="Luxury Room">Luxury Room (₹5,999/N)</option>
                    </select>
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="search-field-label">Check-In Date</label>
                    <input type="date" class="search-input" name="check_in" min="<?= date('Y-m-d'); ?>" required>
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="search-field-label">Check-Out Date</label>
                    <input type="date" class="search-input" name="check_out" min="<?= date('Y-m-d'); ?>" required>
                </div>
                <div class="col-lg-3 col-md-12 d-flex align-items-end">
                    <button type="button" class="btn btn-red w-100 py-3 font-serif" onclick="handleBookingSubmit(event)">Check Availability</button>
                </div>
            </div>
        </div>

        <!-- Guest Details Modal (only rendered and used when unauthenticated) -->
        <?php if (!isset($_SESSION['user_id'])): ?>
        <div class="modal fade" id="guestDetailsModal" tabindex="-1" aria-labelledby="guestModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow-lg">
                    <div class="modal-header border-0 bg-light rounded-top-4 py-3">
                        <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2" id="guestModalLabel">
                            <span class="material-icons-outlined text-danger">lock_open</span> Complete Your Reservation
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <!-- Stay Summary Mini Card -->
                        <div class="card bg-light border-0 p-3 mb-4 rounded-3">
                            <h6 class="fw-bold mb-2 text-dark small text-uppercase letter-spacing-1">Reservation Summary</h6>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="material-icons-outlined text-danger fs-6">bed</span>
                                <span id="summaryRoomType" class="fw-bold small text-secondary">Normal Room</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="material-icons-outlined text-danger fs-6">calendar_month</span>
                                <span id="summaryDates" class="small text-secondary">Dates</span>
                            </div>
                        </div>

                        <!-- Registration fields -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Guest Full Name</label>
                            <input type="text" class="form-control" name="customer_name" placeholder="John Doe" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted text-uppercase">Email Address</label>
                            <input type="email" class="form-control" name="email" placeholder="john@example.com" required>
                        </div>
                        <div class="alert alert-info py-2 small d-flex gap-2 align-items-start mt-3 mb-0">
                            <span class="material-icons-outlined fs-5">info</span>
                            <div>
                                Registering a guest account lets you track your stays, view logs, and request cancellations.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 bg-light rounded-bottom-4 justify-content-between">
                        <button type="button" class="btn btn-outline-secondary btn-sm fw-bold px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-red btn-sm fw-bold px-4 py-2">Confirm & Reserve</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </form>
</div>

<!-- Rooms Showcase Grid -->
<div id="rooms" class="container my-5 pt-4">
    <div class="text-center mb-5">
        <h6 class="text-danger text-uppercase fw-bold small letter-spacing-1">Luxury Accommodation</h6>
        <h2 class="fw-bold text-dark">Our Premium Guest Suites</h2>
        <p class="text-muted col-lg-6 mx-auto small">Select from our meticulously designed residential layouts. Click on any card for full details and gallery access.</p>
    </div>

    <div class="row g-4">
        <!-- Normal Room Card -->
        <div class="col-md-6">
            <div class="card room-card border-0 shadow-sm h-100" data-bs-toggle="modal" data-bs-target="#normalRoomModal">
                <div class="room-card-img-wrapper">
                    <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80" class="room-card-img" alt="Normal Room">
                </div>
                <div class="room-card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="room-card-title mb-0">Normal Room</h5>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 10px;">Bedroom & Bathroom Specs</span>
                    </div>
                    <p class="text-muted small mb-4">Featuring a cozy layouts, private balcony, king-sized bed, integrated ambient lighting, and complimentary super-speed resort Wi-Fi.</p>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <span class="room-card-price">₹2,499 <span class="text-muted small fw-normal">/ night</span></span>
                        <span class="text-danger small fw-bold d-flex align-items-center gap-1">Details <span class="material-icons-outlined fs-6">chevron_right</span></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Luxury Room Card -->
        <div class="col-md-6">
            <div class="card room-card border-0 shadow-sm h-100" data-bs-toggle="modal" data-bs-target="#luxuryRoomModal">
                <div class="room-card-img-wrapper">
                    <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=800&q=80" class="room-card-img" alt="Luxury Room">
                </div>
                <div class="room-card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="room-card-title mb-0">Luxury Room</h5>
                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 10px;">Jacuzzi Suite Specs</span>
                    </div>
                    <p class="text-muted small mb-4">Comes with two expansive bedrooms, a private lounge lounge, ocean-facing panoramic window walls, fully-stocked minibar, and master jacuzzi bath.</p>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                        <span class="room-card-price">₹5,999 <span class="text-muted small fw-normal">/ night</span></span>
                        <span class="text-danger small fw-bold d-flex align-items-center gap-1">Details <span class="material-icons-outlined fs-6">chevron_right</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Resort Amenities Grid Section -->
<div id="amenities" class="bg-white py-5 border-top border-bottom">
    <div class="container py-3">
        <div class="text-center mb-5">
            <h6 class="text-danger text-uppercase fw-bold small letter-spacing-1">Resort Features</h6>
            <h2 class="fw-bold text-dark mb-2">Unparalleled Resort Amenities</h2>
            <p class="text-muted col-lg-6 mx-auto small">Every aspect of your stay is curated for comfort. Discover why Grand Horizon remains the premier coastal retreat.</p>
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6 amenity-card">
                <div class="p-3">
                    <div class="amenity-icon-wrapper">
                        <span class="material-icons-outlined fs-3">pool</span>
                    </div>
                    <h6 class="fw-bold">Infinity Pool</h6>
                    <p class="text-muted small mb-0">Ocean-facing swimming pool with private sunbeds.</p>
                </div>
            </div>
            <div class="col-md-3 col-6 amenity-card">
                <div class="p-3">
                    <div class="amenity-icon-wrapper">
                        <span class="material-icons-outlined fs-3">spa</span>
                    </div>
                    <h6 class="fw-bold">Wellness Spa</h6>
                    <p class="text-muted small mb-0">Therapeutic massages and rejuvenating steam baths.</p>
                </div>
            </div>
            <div class="col-md-3 col-6 amenity-card">
                <div class="p-3">
                    <div class="amenity-icon-wrapper">
                        <span class="material-icons-outlined fs-3">restaurant</span>
                    </div>
                    <h6 class="fw-bold">Fine Dining</h6>
                    <p class="text-muted small mb-0">World-class multi-cuisine bar and seaside grill.</p>
                </div>
            </div>
            <div class="col-md-3 col-6 amenity-card">
                <div class="p-3">
                    <div class="amenity-icon-wrapper">
                        <span class="material-icons-outlined fs-3">wifi</span>
                    </div>
                    <h6 class="fw-bold">Free Ultra Wi-Fi</h6>
                    <p class="text-muted small mb-0">High-speed connectivity throughout the entire resort.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer/Branding section -->
<div id="resort" class="bg-dark text-white py-5">
    <div class="container text-center py-4">
        <h4 class="fw-bold mb-3">GRAND HORIZON RESORT</h4>
        <p class="text-white-50 small col-lg-6 mx-auto">Providing world-class hospitality in Goa. Book your holiday stay seamlessly with our modern reservation network.</p>
        <hr class="border-secondary my-4">
        <p class="text-white-50 small mb-0">&copy; <?= date('Y'); ?> Grand Horizon Resort. All rights reserved. Managed locally in XAMPP.</p>
    </div>
</div>

<!-- Normal Room Modal -->
<div class="modal fade" id="normalRoomModal" tabindex="-1" aria-labelledby="normalRoomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 bg-light rounded-top-4 py-3">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2" id="normalRoomModalLabel">
                    🏨 Normal Room Vista Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Room Images Row -->
                <div class="row g-2 mb-4">
                    <div class="col-md-6">
                        <div class="rounded-3 overflow-hidden" style="height: 240px;">
                            <img src="https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80" class="w-100 h-100" style="object-fit: cover;" alt="Normal Bedroom">
                        </div>
                        <div class="text-center small text-muted mt-1">Cozy Bedroom Space</div>
                    </div>
                    <div class="col-md-6">
                        <div class="rounded-3 overflow-hidden" style="height: 240px;">
                            <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=800&q=80" class="w-100 h-100" style="object-fit: cover;" alt="Normal Bathroom">
                        </div>
                        <div class="text-center small text-muted mt-1">Modern Clean Washroom</div>
                    </div>
                </div>

                <!-- Room Specifications & Details -->
                <div class="row g-4">
                    <div class="col-md-7">
                        <h6 class="fw-bold text-dark border-bottom pb-2">Room Overview</h6>
                        <p class="text-muted small">
                            Our Normal Room offers a cozy and functional retreat, ideal for solo travelers or couples. It features a spacious layout with a beautiful private balcony overlooking the resort gardens. It combines simple elegance with all key comfort facilities.
                        </p>
                        <div class="d-flex gap-4 my-3">
                            <div>
                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 10px;">Bedrooms</small>
                                <span class="fw-bold text-dark">🛏️ 1 Bedroom</span>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 10px;">Washrooms</small>
                                <span class="fw-bold text-dark">🚿 1 Washroom</span>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 10px;">Bed Type</small>
                                <span class="fw-bold text-dark">👑 King Bed</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <h6 class="fw-bold text-dark border-bottom pb-2">Available Amenities</h6>
                        <ul class="list-unstyled row g-2 small text-muted">
                            <li class="col-6">📶 Free High-speed Wi-Fi</li>
                            <li class="col-6">❄️ Air Conditioning</li>
                            <li class="col-6">🌅 Private Balcony</li>
                            <li class="col-6">📺 43" Smart TV</li>
                            <li class="col-6">☕ Tea/Coffee Maker</li>
                            <li class="col-6">🚿 Walk-in Shower</li>
                            <li class="col-6">🧴 Premium Toiletries</li>
                            <li class="col-6">🪞 Full Length Mirror</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light rounded-bottom-4 justify-content-between">
                <div>
                    <span class="text-muted small">Tariff: </span>
                    <strong class="text-danger fs-5">₹2,499</strong> <span class="text-muted small">/ night</span>
                </div>
                <button type="button" class="btn btn-danger fw-bold px-4" data-bs-dismiss="modal" onclick="selectRoomAndScroll('Normal Room')">Proceed to Booking</button>
            </div>
        </div>
    </div>
</div>

<!-- Luxury Room Modal -->
<div class="modal fade" id="luxuryRoomModal" tabindex="-1" aria-labelledby="luxuryRoomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 bg-light rounded-top-4 py-3">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2" id="luxuryRoomModalLabel">
                    ✨ Luxury Room Horizon Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Room Images Row -->
                <div class="row g-2 mb-4">
                    <div class="col-md-6">
                        <div class="rounded-3 overflow-hidden" style="height: 240px;">
                            <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?auto=format&fit=crop&w=800&q=80" class="w-100 h-100" style="object-fit: cover;" alt="Luxury Bedroom">
                        </div>
                        <div class="text-center small text-muted mt-1">Master Bedroom Suite</div>
                    </div>
                    <div class="col-md-6">
                        <div class="rounded-3 overflow-hidden" style="height: 240px;">
                            <img src="https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?auto=format&fit=crop&w=800&q=80" class="w-100 h-100" style="object-fit: cover;" alt="Luxury Bathroom">
                        </div>
                        <div class="text-center small text-muted mt-1">Luxury Jacuzzi Washroom</div>
                    </div>
                </div>

                <!-- Room Specifications & Details -->
                <div class="row g-4">
                    <div class="col-md-7">
                        <h6 class="fw-bold text-dark border-bottom pb-2">Room Overview</h6>
                        <p class="text-muted small">
                            Our Luxury Room Suite provides ultimate elegance and comfort. Spanning over two separate premium bedrooms and a separate living lounge, it comes with full ocean-facing glass walls, a stocked minibar, and a magnificent master washroom containing a private jacuzzi bathtub.
                        </p>
                        <div class="d-flex gap-4 my-3">
                            <div>
                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 10px;">Bedrooms</small>
                                <span class="fw-bold text-dark">🛏️ 2 Bedrooms</span>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 10px;">Washrooms</small>
                                <span class="fw-bold text-dark">🛁 2 Washrooms</span>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase fw-bold" style="font-size: 10px;">Key Feature</small>
                                <span class="fw-bold text-dark">🛁 Private Jacuzzi</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <h6 class="fw-bold text-dark border-bottom pb-2">Premium Amenities</h6>
                        <ul class="list-unstyled row g-2 small text-muted">
                            <li class="col-6">📶 Free Ultra-speed Wi-Fi</li>
                            <li class="col-6">❄️ Advanced Climate Control</li>
                            <li class="col-6">🛁 Private Jacuzzi Tub</li>
                            <li class="col-6">🛋️ Separate Living Lounge</li>
                            <li class="col-6">🍷 Fully Stocked Minibar</li>
                            <li class="col-6">📺 55" 4K Smart TVs (x2)</li>
                            <li class="col-6">🍽️ 24/7 Room Service</li>
                            <li class="col-6">☕ Espresso Machine</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-light rounded-bottom-4 justify-content-between">
                <div>
                    <span class="text-muted small">Tariff: </span>
                    <strong class="text-danger fs-5">₹5,999</strong> <span class="text-muted small">/ night</span>
                </div>
                <button type="button" class="btn btn-danger fw-bold px-4" data-bs-dismiss="modal" onclick="selectRoomAndScroll('Luxury Room')">Proceed to Booking</button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle (with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Interactive booking workflow JavaScript -->
<script>
function selectRoomAndScroll(roomType) {
    const selectEl = document.querySelector('[name="room_type"]');
    if (selectEl) {
        selectEl.value = roomType;
    }
    // Delay scroll to allow Bootstrap modal hide transitions to finish and prevent focus restoration issues
    setTimeout(() => {
        const bookSection = document.getElementById('book-section');
        if (bookSection) {
            bookSection.scrollIntoView({ behavior: 'smooth' });
        }
        if (selectEl) {
            selectEl.focus({ preventScroll: true });
        }
    }, 350);
}

function handleBookingSubmit(e) {
    const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
    
    // Get the form fields
    const roomType = document.querySelector('[name="room_type"]').value;
    const checkIn = document.querySelector('[name="check_in"]').value;
    const checkOut = document.querySelector('[name="check_out"]').value;
    
    // Calculate client local date in YYYY-MM-DD format (timezone-safe)
    const localToday = new Date();
    const year = localToday.getFullYear();
    const month = String(localToday.getMonth() + 1).padStart(2, '0');
    const day = String(localToday.getDate()).padStart(2, '0');
    const today = `${year}-${month}-${day}`;

    // Validate dates
    if (!checkIn || !checkOut) {
        alert("Please select both Check-In and Check-Out dates!");
        return;
    }
    if (checkIn < today) {
        alert("Check-In date cannot be in the past!");
        return;
    }
    if (checkOut < checkIn) {
        alert("Check-Out date cannot be earlier than Check-In date!");
        return;
    }

    if (isLoggedIn) {
        // If user is authenticated, submit form directly
        document.getElementById('bookingForm').submit();
    } else {
        // Update summary text in the guest modal
        document.getElementById('summaryRoomType').innerText = roomType;
        document.getElementById('summaryDates').innerText = checkIn + " to " + checkOut;
        
        // Show the bootstrap modal programmatically
        const guestModal = new bootstrap.Modal(document.getElementById('guestDetailsModal'));
        guestModal.show();
    }
}
</script>

</body>
</html>