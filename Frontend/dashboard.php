<?php
session_start();

if(!isset($_SESSION['user_name'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Arial;
        }

        /* NAVBAR */
        .topbar {
            background: #003580;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
        }

        .logo {
            font-size: 20px;
            font-weight: bold;
        }

        /* CENTER MENU */
        .menu {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 40px;
        }

        .menu a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .menu a:hover {
            color: #ffd700;
        }

        /* RIGHT SIDE */
        .nav-buttons a {
            color: white;
            margin-left: 15px;
            text-decoration: none;
        }

        /* HERO SECTION */
        .hero-section {
            background: #ffcc00;
            padding: 40px;
            text-align: center;
        }

        .hero-text h1 {
            font-size: 40px;
        }

        .hero-image img {
            width: 80%;
            max-width: 800px;
        }

        /* FEATURES */
        .hero-features {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            margin-top: 20px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .divider {
            width: 1px;
            height: 40px;
            background: black;
        }
    </style>
</head>

<body>

<!-- ✅ NAVBAR -->
<div class="topbar">
    <div class="logo">HostelBooking</div>

    <div class="menu">
        <a href="rooms.php">Rooms</a>
        <a href="available.php">Available</a>
        <a href="booking.php">Booking</a>
    </div>

    <div class="nav-buttons">
        <span><?php echo $_SESSION['user_name']; ?></span>
       <a href="logout.php">Logout</a>
    </div>
</div>

<!-- ✅ HERO SECTION -->
<div class="hero-section">

    <div class="hero-text">
        <h1>Inspired by <span>home</span></h1>
        <p>Welcome to a cozy catalyst for your dreams.</p>
    </div>

    <div class="hero-image">
        <img src="../image/people.png" alt="Hostel Image">
    </div>

    <div class="hero-features">

        <div class="feature">
            <div>🏨</div>
            <div>
                <strong>5000+</strong><br>living spaces
            </div>
        </div>

        <div class="divider"></div>

        <div class="feature">
            <div>🛎</div>
            <div>
                <strong>World-class</strong><br>amenities
            </div>
        </div>

        <div class="divider"></div>

        <div class="feature">
            <div>💡</div>
            <div>
                <strong>Focus on</strong><br>all-round development
            </div>
        </div>

    </div>

</div>

</body>
</html>