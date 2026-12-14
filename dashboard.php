<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SwiftDrive</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header scrolled">
    <div class="container nav-container">
        <a class="logo" href="index.php">SwiftDrive</a>

        <nav class="nav-menu">
            <a href="index.php">Home</a>
            <a href="vehicles.php">Vehicles</a>
            <a href="my_bookings.php">My Bookings</a>
            <a href="profile.php">My Profile</a>

            <?php if ($_SESSION["role"] == "admin") { ?>
                <a href="admin_dashboard.php">Admin Panel</a>
            <?php } ?>

            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="dashboard-page">
    <div class="dashboard-box">

        <?php if ($_SESSION["role"] == "admin") { ?>
            <p class="small-title">ADMIN DASHBOARD</p>
        <?php } else { ?>
            <p class="small-title">CUSTOMER DASHBOARD</p>
        <?php } ?>

        <h1>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!</h1>
        <p>You have successfully logged in to SwiftDrive Rentals.</p>

        <a class="primary-btn" href="vehicles.php">Browse Vehicles</a>
        <a class="primary-btn" href="my_bookings.php">My Bookings</a>
        <a class="primary-btn" href="profile.php">My Profile</a>

        <?php if ($_SESSION["role"] == "admin") { ?>
            <a class="primary-btn" href="admin_dashboard.php">Admin Panel</a>
        <?php } ?>

        <a class="primary-btn" href="logout.php">Logout</a>
    </div>
</main>

</body>
</html>