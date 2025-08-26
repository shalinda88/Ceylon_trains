<?php

session_start();
require_once 'db_connection.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$user_type = $is_logged_in ? $_SESSION['user_type'] : '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ceylone Trains - Book Fast Travel Smart.</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero {
            background: linear-gradient(135deg, var(--primary-orange), var(--primary-orange));
            color: var(--white);
            text-align: center;
            padding: 6rem 0;
            position: relative;
            overflow: hidden;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            animation: backgroundSlider 8s infinite;
        }

        @keyframes backgroundSlider {
            0%, 45% {
                background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('images/image_1.jpg');
            }
            55%, 100% {
                background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('images/image_2.jpg');
            }
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 1;
        }

        .hero .container {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: var(--spacing-lg);
            line-height: 1.2;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7);
            color: var(--white);
        }

        .hero p {
            font-size: 1.25rem;
            margin-bottom: var(--spacing-xl);
            opacity: 0.95;
            color: var(--white);
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.7);
        }

        .hero .btn {
            background: rgba(255, 255, 255, 0.9);
            color: #2c3e50;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .hero .btn:hover {
            background: rgba(255, 255, 255, 1);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        /* Slider indicators */
        .slider-indicators {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 0.5rem;
            z-index: 3;
        }

        .slider-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            border: 2px solid rgba(255, 255, 255, 0.8);
            animation: dotAnimation 8s infinite;
        }

        .slider-dot:nth-child(1) {
            animation-delay: 0s;
        }

        .slider-dot:nth-child(2) {
            animation-delay: 4s;
        }

        @keyframes dotAnimation {
            0%, 45% {
                background: rgba(255, 255, 255, 1);
                transform: scale(1.2);
            }
            55%, 100% {
                background: rgba(255, 255, 255, 0.5);
                transform: scale(1);
            }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .hero .btn {
                display: block;
                margin: 0.5rem auto;
                width: fit-content;
            }
        }
    </style>
</head>

<body>
    <!-- Header and Navigation -->
    <header class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">
                    <img src="images/logo.jpg" alt="Ceylone Trains Logo" style="height: 150px; width: auto;">
                </div>
                <ul class="nav_links">
                    <li><a href="index.php">Home</a></li>
                    <?php if ($is_logged_in): ?>
                        <?php if ($user_type === 'admin'): ?>
                            <li><a href="admin/dashboard.php">Admin Panel</a></li>
                        <?php elseif ($user_type === 'operator'): ?>
                            <li><a href="operator/dashboard.php">Operator Panel</a></li>
                        <?php elseif ($user_type === 'passenger'): ?>
                            <li><a href="passenger/dashboard.php">My Dashboard</a></li>
                            <li><a href="search_train.php">Search traines</a></li>
                            <li><a href="send_parcel.php">Parcel</a></li>
                            <li><a href="my_bookings.php">My Bookings</a></li>
                            <li><a href="my_parcels.php">My Parcels</a></li>
                    <li ><a href="travel_form.php">AI Form</a></li>

                        <?php endif; ?>
                        <li><a href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <?php if ($is_logged_in): ?>
            <div class="container" style="padding: 20px 0;">
                <div class="user_info">
                    Welcome back, <?php echo htmlspecialchars($user_name); ?>!
                    (<?php echo ucfirst($user_type); ?>)
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['logout']) && $_GET['logout'] === 'success'): ?>
            <div class="container" style="padding: 20px 0;">
                <div class="alert alert_success">
                    You have been successfully logged out. Thank you for using Ceylone Trains!
                </div>
            </div>
        <?php endif; ?>

        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <h1>Travel Smart with Ceylone Trains</h1>
                <p>Book Your Train Tickets Online – Fast, Easy, Convenient.</p>
                <?php if (!$is_logged_in): ?>
                    <a href="register.php" class="btn">Get Started</a>
                <?php else: ?>
                    <a href="search_train.php" class="btn">Search traines</a>
                    <a href="send_parcel.php" class="btn">Send Parcels</a>
                <?php endif; ?>
            </div>
            <div class="slider-indicators">
                <div class="slider-dot"></div>
                <div class="slider-dot"></div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features">
            <div class="container">
                <h2 style="text-align: center; margin-bottom: 1rem;">Why Choose Ceylone Trains?</h2>
                <div class="features_grid">
                    <div class="feature_card">
                        <div class="feature_icon">🎯</div>
                        <h3>Smart Seat Selection</h3>
                        <p>Our unique gender-based seat visualization helps you choose seats with comfort and privacy in
                            mind.</p>
                    </div>
                    <div class="feature_card">
                        <div class="feature_icon">⚡</div>
                        <h3>Quick Booking</h3>
                        <p>Book your tickets in minutes with our streamlined booking process and instant confirmation.
                        </p>
                    </div>
                    <div class="feature_card">
                        <div class="feature_icon">🔒</div>
                        <h3>Secure Payments</h3>
                        <p>Your payment information is protected with industry-standard security measures.</p>
                    </div>
                    <div class="feature_card">
                        <div class="feature_icon">📱</div>
                        <h3>Digital Tickets</h3>
                        <p>Get instant digital tickets that you can download or print for hassle-free travel.</p>
                    </div>
                    <div class="feature_card">
                        <div class="feature_icon">📦</div>
                        <h3>Parcel Service</h3>
                        <p>Send parcels along with passenger routes for convenient and affordable delivery.</p>
                    </div>
                    <div class="feature_card">
                        <div class="feature_icon">⭐</div>
                        <h3>Reviews & Ratings</h3>
                        <p>Read reviews from other passengers and rate your travel experience.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Ceylone Trains. All rights reserved. | Ceylone Trains Online Ticket Booking System</p>
        </div>
    </footer>
</body>

</html>