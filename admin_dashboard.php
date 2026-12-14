<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") != "admin") {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied | SwiftDrive</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

    <main class="access-page">
        <div class="access-box">
            <p class="access-title">ACCESS DENIED</p>
            <h1>Admin Access Only</h1>
            <p class="access-text">
                You do not have permission to access the SwiftDrive administrator dashboard.
            </p>
            <a class="access-btn" href="dashboard.php">Go to Dashboard</a>
        </div>
    </main>

</body>
</html>
<?php
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = (int)$_POST["booking_id"];
    $booking_status = $_POST["booking_status"];

    if (
        $booking_status == "Pending" ||
        $booking_status == "Confirmed" ||
        $booking_status == "Cancelled"
    ) {
        $update_sql = "UPDATE bookings
                       SET booking_status='$booking_status'
                       WHERE booking_id='$booking_id'";

        if ($conn->query($update_sql) === TRUE) {
            $message = "Booking status updated successfully.";
        }
    }
}

$sql = "SELECT bookings.*, users.full_name, users.email,
        vehicles.brand, vehicles.model, vehicles.registration_no
        FROM bookings
        INNER JOIN users ON bookings.user_id = users.user_id
        INNER JOIN vehicles ON bookings.vehicle_id = vehicles.vehicle_id
        ORDER BY bookings.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | SwiftDrive</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header scrolled">
    <div class="container nav-container">
        <a class="logo" href="index.php">SwiftDrive Admin</a>

        <nav class="nav-menu">
            <a href="vehicles.php">Vehicles</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="admin_vehicles.php">Manage Vehicles</a>
            <a href="admin_inquiries.php">Inquiries</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="my-bookings-page">
    <div class="container">
        <p class="small-title">ADMIN PANEL</p>
        <h1>Manage Bookings</h1>
        <p class="vehicles-intro">
            View customer bookings and update their status.
        </p>

        <a class="primary-btn" href="admin_vehicles.php">Manage Vehicles</a>
        <a class="primary-btn" href="admin_inquiries.php">Customer Inquiries</a>
        <a class="primary-btn" href="admin_condition_reports.php">Condition Reports</a>
        <a class="primary-btn" href="admin_mileage_fuel.php">Mileage & Fuel</a>
        <a class="primary-btn" href="admin_maintenance.php">Maintenance Records</a>
        <a class="primary-btn" href="admin_penalties.php">Late Penalties</a>

        <br><br>

        <?php if ($message != "") { ?>
            <p class="admin-message"><?php echo $message; ?></p>
        <?php } ?>

        <div class="bookings-table-box">
            <table class="bookings-table">
                <tr>
                    <th>Reference</th>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Dates</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>

                <?php while ($booking = $result->fetch_assoc()) { ?>
                    <tr>
                        <td>
                            <?php echo htmlspecialchars($booking["booking_reference"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($booking["full_name"]); ?><br>
                            <small><?php echo htmlspecialchars($booking["email"]); ?></small>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($booking["brand"] . " " . $booking["model"]); ?><br>
                            <small><?php echo htmlspecialchars($booking["registration_no"]); ?></small>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($booking["pickup_date"]); ?><br>
                            to <?php echo htmlspecialchars($booking["return_date"]); ?>
                        </td>

                        <td>
                            LKR <?php echo number_format($booking["total_amount"], 2); ?>
                        </td>

                        <td>
                            <span class="status-badge">
                                <?php echo htmlspecialchars($booking["booking_status"]); ?>
                            </span>
                        </td>

                        <td>
                            <form action="admin_dashboard.php" method="post">
                                <input
                                    type="hidden"
                                    name="booking_id"
                                    value="<?php echo $booking["booking_id"]; ?>"
                                >

                                <select name="booking_status">
                                    <option value="Pending">Pending</option>
                                    <option value="Confirmed">Confirmed</option>
                                    <option value="Cancelled">Cancelled</option>
                                </select>

                                <button class="admin-update-btn" type="submit">
                                    Update
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</main>

</body>
</html>