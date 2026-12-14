<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    die("Access denied. Admin only.");
}

$message = "";

/* Add penalty */
if (isset($_POST["add_penalty"])) {

    $booking_id = (int)$_POST["booking_id"];
    $late_hours = (int)$_POST["late_hours"];
    $penalty_amount = (float)$_POST["penalty_amount"];
    $penalty_status = $conn->real_escape_string($_POST["penalty_status"]);

    $sql = "INSERT INTO late_return_penalties
            (booking_id, late_hours, penalty_amount, penalty_status)
            VALUES
            ('$booking_id', '$late_hours', '$penalty_amount', '$penalty_status')";

    if ($conn->query($sql) === TRUE) {
        $message = "Late return penalty saved successfully.";
    } else {
        $message = "Error: " . $conn->error;
    }
}

/* Update penalty status */
if (isset($_POST["update_penalty"])) {

    $penalty_id = (int)$_POST["penalty_id"];
    $penalty_status = $conn->real_escape_string($_POST["penalty_status"]);

    $sql = "UPDATE late_return_penalties
            SET penalty_status='$penalty_status'
            WHERE penalty_id='$penalty_id'";

    if ($conn->query($sql) === TRUE) {
        $message = "Penalty status updated successfully.";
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

$penalties_sql = "SELECT late_return_penalties.*, bookings.booking_reference,
                  users.full_name, vehicles.brand, vehicles.model
                  FROM late_return_penalties
                  INNER JOIN bookings
                  ON late_return_penalties.booking_id = bookings.booking_id
                  INNER JOIN users ON bookings.user_id = users.user_id
                  INNER JOIN vehicles ON bookings.vehicle_id = vehicles.vehicle_id
                  ORDER BY late_return_penalties.penalty_id DESC";

$penalties_result = $conn->query($penalties_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Late Return Penalties | SwiftDrive</title>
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
        <h1>Late Return Penalties</h1>

        <?php if ($message != "") { ?>
            <p class="form-message success-message"><?php echo $message; ?></p>
        <?php } ?>

        <div class="booking-box">
            <h2>Add Late Return Penalty</h2>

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

                <label>Late Hours</label>
                <input type="number" name="late_hours"
                       min="1" placeholder="Example: 5" required>

                <label>Penalty Amount (LKR)</label>
                <input type="number" name="penalty_amount"
                       min="0" placeholder="Example: 2500" required>

                <label>Penalty Status</label>
                <select name="penalty_status" required>
                    <option value="Pending">Pending</option>
                    <option value="Paid">Paid</option>
                </select>

                <button type="submit" name="add_penalty">Save Penalty</button>
            </form>
        </div>

        <br>

        <div class="bookings-table-box">
            <table class="bookings-table">
                <tr>
                    <th>Reference</th>
                    <th>Customer</th>
                    <th>Vehicle</th>
                    <th>Late Hours</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>

                <?php while ($penalty = $penalties_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($penalty["booking_reference"]); ?></td>
                        <td><?php echo htmlspecialchars($penalty["full_name"]); ?></td>
                        <td>
                            <?php
                            echo htmlspecialchars(
                                $penalty["brand"] . " " . $penalty["model"]
                            );
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($penalty["late_hours"]); ?> hours</td>
                        <td>LKR <?php echo number_format($penalty["penalty_amount"], 2); ?></td>
                        <td>
                            <span class="status-badge">
                                <?php echo htmlspecialchars($penalty["penalty_status"]); ?>
                            </span>
                        </td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="penalty_id"
                                       value="<?php echo $penalty["penalty_id"]; ?>">

                                <select name="penalty_status">
                                    <option value="Pending">Pending</option>
                                    <option value="Paid">Paid</option>
                                </select>

                                <button type="submit" name="update_penalty">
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