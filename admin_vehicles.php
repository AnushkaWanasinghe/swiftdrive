<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    die("Access denied. Admin only.");
}

$message = "";

/* Add new vehicle */
if (isset($_POST["add_vehicle"])) {

    $brand = $conn->real_escape_string(trim($_POST["brand"]));
    $model = $conn->real_escape_string(trim($_POST["model"]));
    $vehicle_type = $conn->real_escape_string($_POST["vehicle_type"]);
    $registration_no = $conn->real_escape_string(trim($_POST["registration_no"]));
    $transmission = $conn->real_escape_string($_POST["transmission"]);
    $seats = (int)$_POST["seats"];
    $daily_rate = (float)$_POST["daily_rate"];
    $weekly_rate = $daily_rate * 7;
    $description = $conn->real_escape_string(trim($_POST["description"]));

    $sql = "INSERT INTO vehicles
            (brand, model, vehicle_type, registration_no, transmission, seats,
             daily_rate, weekly_rate, status, description, image)
            VALUES
            ('$brand', '$model', '$vehicle_type', '$registration_no',
             '$transmission', '$seats', '$daily_rate', '$weekly_rate',
             'Available', '$description', '')";

    if ($conn->query($sql) === TRUE) {
        $message = "Vehicle added successfully.";
    } else {
        $message = "Error: " . $conn->error;
    }
}

/* Update vehicle status */
if (isset($_POST["update_status"])) {

    $vehicle_id = (int)$_POST["vehicle_id"];
    $status = $conn->real_escape_string($_POST["status"]);

    $sql = "UPDATE vehicles SET status='$status'
            WHERE vehicle_id='$vehicle_id'";

    if ($conn->query($sql) === TRUE) {
        $message = "Vehicle status updated successfully.";
    } else {
        $message = "Error: " . $conn->error;
    }
}

$result = $conn->query("SELECT * FROM vehicles ORDER BY vehicle_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Vehicles | SwiftDrive</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header scrolled">
    <div class="container nav-container">
        <a class="logo" href="index.php">SwiftDrive</a>

        <nav class="nav-menu">
            <a href="dashboard.php">Dashboard</a>
            <a href="admin_dashboard.php">Admin Panel</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>
</header>

<main class="my-bookings-page">
    <div class="container">

        <p class="small-title">ADMIN AREA</p>
        <h1>Manage Vehicles</h1>

        <?php if ($message != "") { ?>
            <p class="form-message success-message"><?php echo $message; ?></p>
        <?php } ?>

        <div class="booking-box">
            <h2>Add New Vehicle</h2>

            <form method="post" class="auth-form">

                <label>Brand</label>
                <input type="text" name="brand" placeholder="Example: Toyota" required>

                <label>Model</label>
                <input type="text" name="model" placeholder="Example: Axio 2020" required>

                <label>Vehicle Type</label>
                <select name="vehicle_type" required>
                    <option value="Car">Car</option>
                    <option value="Van">Van</option>
                    <option value="SUV">SUV</option>
                </select>

                <label>Registration Number</label>
                <input type="text" name="registration_no" placeholder="Example: CAA-1234" required>

                <label>Transmission</label>
                <select name="transmission" required>
                    <option value="Automatic">Automatic</option>
                    <option value="Manual">Manual</option>
                </select>

                <label>Number of Seats</label>
                <input type="number" name="seats" min="1" required>

                <label>Daily Rate (LKR)</label>
                <input type="number" name="daily_rate" min="1" required>

                <label>Description</label>
                <textarea name="description" rows="4" placeholder="Short vehicle description" required></textarea>

                <button type="submit" name="add_vehicle">Add Vehicle</button>
            </form>
        </div>

        <br>

        <div class="bookings-table-box">
            <table class="bookings-table">
                <tr>
                    <th>Vehicle</th>
                    <th>Registration</th>
                    <th>Type</th>
                    <th>Daily Rate</th>
                    <th>Current Status</th>
                    <th>Update Status</th>
                </tr>

                <?php while ($vehicle = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($vehicle["brand"] . " " . $vehicle["model"]); ?></td>
                        <td><?php echo htmlspecialchars($vehicle["registration_no"]); ?></td>
                        <td><?php echo htmlspecialchars($vehicle["vehicle_type"]); ?></td>
                        <td>LKR <?php echo number_format($vehicle["daily_rate"], 2); ?></td>
                        <td>
                            <span class="status-badge">
                                <?php echo htmlspecialchars($vehicle["status"]); ?>
                            </span>
                        </td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="vehicle_id"
                                       value="<?php echo $vehicle["vehicle_id"]; ?>">

                                <select name="status">
                                    <option value="Available">Available</option>
                                    <option value="Rented">Rented</option>
                                    <option value="Maintenance">Maintenance</option>
                                </select>

                                <button type="submit" name="update_status">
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