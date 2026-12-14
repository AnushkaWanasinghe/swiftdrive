<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    die("Access denied. Admin only.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $booking_id = (int)$_POST["booking_id"];
    $start_mileage = (int)$_POST["start_mileage"];
    $end_mileage = (int)$_POST["end_mileage"];

    $start_fuel_level = $conn->real_escape_string($_POST["start_fuel_level"]);
    $end_fuel_level = $conn->real_escape_string($_POST["end_fuel_level"]);

    if ($end_mileage < $start_mileage) {
        $message = "End mileage cannot be lower than start mileage.";
    } else {

        $sql = "INSERT INTO mileage_fuel_records
                (booking_id, start_mileage, end_mileage,
                 start_fuel_level, end_fuel_level, record_date)
                VALUES
                ('$booking_id', '$start_mileage', '$end_mileage',
                 '$start_fuel_level', '$end_fuel_level', CURDATE())";

        if ($conn->query($sql) === TRUE) {
            $message = "Mileage and fuel record saved successfully.";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}

$bookings_sql = "SELECT bookings.booking_id, bookings.booking_reference,
                 users.full_name, vehicles.brand, vehicles.model
                 FROM bookings
                 INNER JOIN users ON bookings.user_id = users.user_id
                 INNER JOIN vehicles ON bookings.vehicle_id = vehicles.vehicle_id
                 ORDER BY bookings.booking_id DESC";

$bookings_result = $conn->query($bookings_sql);

$records_sql = "SELECT mileage_fuel_records.*, bookings.booking_reference,
                vehicles.brand, vehicles.model
                FROM mileage_fuel_records
                INNER JOIN bookings ON mileage_fuel_records.booking_id = bookings.booking_id
                INNER JOIN vehicles ON bookings.vehicle_id = vehicles.vehicle_id
                ORDER BY mileage_fuel_records.record_id DESC";

$records_result = $conn->query($records_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mileage & Fuel Records | SwiftDrive</title>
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
        <h1>Mileage & Fuel Records</h1>

        <?php if ($message != "") { ?>
            <p class="form-message success-message"><?php echo $message; ?></p>
        <?php } ?>

        <div class="booking-box">
            <h2>Add Mileage & Fuel Record</h2>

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

                <label>Start Mileage (km)</label>
                <input type="number" name="start_mileage"
                       placeholder="Example: 50000" required>

                <label>End Mileage (km)</label>
                <input type="number" name="end_mileage"
                       placeholder="Example: 50250" required>

                <label>Start Fuel Level</label>
                <select name="start_fuel_level" required>
                    <option value="Full">Full</option>
                    <option value="3/4">3/4</option>
                    <option value="1/2">1/2</option>
                    <option value="1/4">1/4</option>
                    <option value="Empty">Empty</option>
                </select>

                <label>End Fuel Level</label>
                <select name="end_fuel_level" required>
                    <option value="Full">Full</option>
                    <option value="3/4">3/4</option>
                    <option value="1/2">1/2</option>
                    <option value="1/4">1/4</option>
                    <option value="Empty">Empty</option>
                </select>

                <button type="submit">Save Record</button>
            </form>
        </div>

        <br>

        <div class="bookings-table-box">
            <table class="bookings-table">
                <tr>
                    <th>Reference</th>
                    <th>Vehicle</th>
                    <th>Start Mileage</th>
                    <th>End Mileage</th>
                    <th>Start Fuel</th>
                    <th>End Fuel</th>
                    <th>Date</th>
                </tr>

                <?php while ($record = $records_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($record["booking_reference"]); ?></td>

                        <td>
                            <?php
                            echo htmlspecialchars(
                                $record["brand"] . " " . $record["model"]
                            );
                            ?>
                        </td>

                        <td><?php echo htmlspecialchars($record["start_mileage"]); ?> km</td>
                        <td><?php echo htmlspecialchars($record["end_mileage"]); ?> km</td>
                        <td><?php echo htmlspecialchars($record["start_fuel_level"]); ?></td>
                        <td><?php echo htmlspecialchars($record["end_fuel_level"]); ?></td>
                        <td><?php echo htmlspecialchars($record["record_date"]); ?></td>
                    </tr>
                <?php } ?>

            </table>
        </div>

    </div>
</main>

</body>
</html>