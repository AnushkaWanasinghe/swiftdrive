<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    die("Access denied. Admin only.");
}

$sql = "SELECT inquiries.*, users.full_name, users.email
        FROM inquiries
        INNER JOIN users ON inquiries.user_id = users.user_id
        ORDER BY inquiries.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Inquiries | SwiftDrive</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header scrolled">
    <div class="container nav-container">
        <a class="logo" href="index.php">SwiftDrive</a>

        <nav class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="admin_dashboard.php">Admin Panel</a>
            <a href="admin_vehicles.php">Manage Vehicles</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="my-bookings-page">
    <div class="container">

        <p class="small-title">ADMIN AREA</p>
        <h1>Customer Inquiries</h1>
        <p class="vehicles-intro">View questions and requests sent by customers.</p>

        <?php if ($result && $result->num_rows > 0) { ?>

            <div class="bookings-table-box">
                <table class="bookings-table">
                    <tr>
                        <th>Customer</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>

                    <?php while ($inquiry = $result->fetch_assoc()) { ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($inquiry["full_name"]); ?><br>
                                <small><?php echo htmlspecialchars($inquiry["email"]); ?></small>
                            </td>

                            <td><?php echo htmlspecialchars($inquiry["subject"]); ?></td>

                            <td><?php echo htmlspecialchars($inquiry["message"]); ?></td>

                            <td>
                                <span class="status-badge">
                                    <?php echo htmlspecialchars($inquiry["inquiry_status"]); ?>
                                </span>
                            </td>

                            <td><?php echo htmlspecialchars($inquiry["created_at"]); ?></td>
                        </tr>
                    <?php } ?>

                </table>
            </div>

        <?php } else { ?>

            <div class="no-bookings">
                <h2>No inquiries yet</h2>
                <p>Customers have not sent any inquiries.</p>
            </div>

        <?php } ?>

    </div>
</main>

</body>
</html>