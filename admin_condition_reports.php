<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    die("Access denied. Admin only.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $booking_id = (int)$_POST["booking_id"];
    $report_type = $conn->real_escape_string($_POST["report_type"]);
    $condition_notes = $conn->real_escape_string(trim($_POST["condition_notes"]));
    $damage_notes = $conn->real_escape_string(trim($_POST["damage_notes"]));

    $sql = "INSERT INTO condition_reports
            (booking_id, report_type, condition_notes, damage_notes, report_date)
            VALUES
            ('$booking_id', '$report_type', '$condition_notes',
             '$damage_notes', CURDATE())";

    if ($conn->query($sql) === TRUE) {
        $message = "Condition report saved successfully.";
    } else {
        $message = "Error: " . $conn->error;
    }
}

$bookings_sql = "SELECT bookings.booking_id, bookings.booking_reference,
                 users.full_name, vehicles.brand, vehicles.model
                 FROM bookings
                 INNER JOIN users ON bookings.user_id = users.user_id
                 INNER JOIN vehicles ON bookings.vehicle_id = vehicles.vehicle_id
                 ORDER BY bookings.booking_id DESC";

$bookings_result = $conn->query($bookings_sql);

$reports_sql = "SELECT condition_reports.*, bookings.booking_reference,
                vehicles.brand, vehicles.model
                FROM condition_reports
                INNER JOIN bookings ON condition_reports.booking_id = bookings.booking_id
                INNER JOIN vehicles ON bookings.vehicle_id = vehicles.vehicle_id
                ORDER BY condition_reports.report_id DESC";

$reports_result = $conn->query($reports_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Condition Reports | SwiftDrive</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header scrolled">
    <div class="container nav-container">
        <a class="logo" href="index.php">SwiftDrive</a>

        <nav class="nav-menu">
            <a href="admin_dashboard.php">Admin Panel</a>
            <a href="admin_vehicles.php">Manage Vehicles</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="my-bookings-page">
    <div class="container">

        <p class="small-title">ADMIN AREA</p>
        <h1>Vehicle Condition Reports</h1>

        <?php if ($message != "") { ?>
            <p class="form-message success-message"><?php echo $message; ?></p>
        <?php } ?>

        <div class="booking-box">
            <h2>Add Condition Report</h2>

            <form method="post" class="auth-form">

                <label>Select Booking</label>
                <select name="booking_id" required>
                    <option value="">Select booking</option>

                    <?php while ($booking = $bookings_result->fetch_assoc()) { ?>
                        <option value="<?php echo $booking["booking_id"]; ?>">
                            <?php
                            echo htmlspecialchars(
                                $booking["booking_reference"] . " - " .
                                $booking["brand"] . " " .
                                $booking["model"] . " - " .
                                $booking["full_name"]
                            );
                            ?>
                        </option>
                    <?php } ?>

                </select>

                <label>Report Type</label>
                <select name="report_type" required>
                    <option value="Pickup">Pickup Condition</option>
                    <option value="Return">Return Condition</option>
                </select>

                <label>Vehicle Condition Notes</label>
                <textarea name="condition_notes" rows="4"
                          placeholder="Example: Vehicle is clean and in good condition."
                          required></textarea>

                <label>Damage Notes</label>
                <textarea name="damage_notes" rows="4"
                          placeholder="Example: No visible damage."></textarea>

                <button type="submit">Save Condition Report</button>
            </form>
        </div>

        <br>

        <div class="bookings-table-box">
            <table class="bookings-table">
                <tr>
                    <th>Reference</th>
                    <th>Vehicle</th>
                    <th>Report Type</th>
                    <th>Condition Notes</th>
                    <th>Damage Notes</th>
                    <th>Date</th>
                </tr>

                <?php while ($report = $reports_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($report["booking_reference"]); ?></td>
                        <td>
                            <?php
                            echo htmlspecialchars(
                                $report["brand"] . " " . $report["model"]
                            );
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($report["report_type"]); ?></td>
                        <td><?php echo htmlspecialchars($report["condition_notes"]); ?></td>
                        <td><?php echo htmlspecialchars($report["damage_notes"]); ?></td>
                        <td><?php echo htmlspecialchars($report["report_date"]); ?></td>
                    </tr>
                <?php } ?>

            </table>
        </div>

    </div>
</main>

</body>
</html>

